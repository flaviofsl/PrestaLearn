<?php
declare(strict_types=1);
namespace Pslms\MoodleCompat\Domain;
use Doctrine\DBAL\Connection;
/**
 * Liga modulos LMS as tabelas mdl_*: grava curso, usuario, matricula, atividade e nota
 * no schema Moodle como esta, mantendo idempotencia por id externo guardado em idnumber/shortname.
 */
final class MoodleSyncService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function syncCourse(int $pslmsCourseId): int {
        $c=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_course` WHERE id_pslms_course=:id",['id'=>$pslmsCourseId]);
        if (!$c) { throw new \DomainException('Course not found.'); }
        $now=time(); $shortname='pslms-'.$pslmsCourseId;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_course WHERE shortname=:s',['s'=>$shortname]);
        $data=['category'=>0,'sortorder'=>0,'fullname'=>(string)$c['title'],'shortname'=>$shortname,'idnumber'=>(string)$pslmsCourseId,
            'summary'=>(string)($c['summary']??''),'format'=>(string)($c['format']??'topics'),'visible'=>(int)($c['visible']??1),
            'startdate'=>isset($c['start_at'])?strtotime((string)$c['start_at']):$now,'enddate'=>isset($c['end_at'])?strtotime((string)$c['end_at']):0,
            'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_course',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_course',$this->insertData('mdl_course',$data));
        return (int)$this->connection->lastInsertId();
    }
    public function syncUser(int $customerId): int {
        $customer=$this->connection->fetchAssociative("SELECT id_customer, firstname, lastname, email FROM `{$this->prefix}customer` WHERE id_customer=:id",['id'=>$customerId]);
        if (!$customer) { throw new \DomainException('Customer not found.'); }
        $now=time(); $username='pslms-'.$customerId;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_user WHERE username=:u',['u'=>$username]);
        $data=['auth'=>'manual','confirmed'=>1,'policyagreed'=>0,'deleted'=>0,'suspended'=>0,'mnethostid'=>1,
            'username'=>$username,'password'=>'','idnumber'=>(string)$customerId,'firstname'=>(string)$customer['firstname'],
            'lastname'=>(string)$customer['lastname'],'email'=>(string)$customer['email'],'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_user',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_user',$this->insertData('mdl_user',$data));
        return (int)$this->connection->lastInsertId();
    }
    public function syncEnrolment(int $pslmsEnrolmentId): int {
        $e=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_enrolment` WHERE id_pslms_enrolment=:id",['id'=>$pslmsEnrolmentId]);
        if (!$e) { throw new \DomainException('Enrolment not found.'); }
        $courseId=$this->syncCourse((int)$e['course_id']); $userId=$this->syncUser((int)$e['customer_id']); $now=time();
        $enrolId=$this->connection->fetchOne("SELECT id FROM mdl_enrol WHERE courseid=:c AND enrol='manual'",['c'=>$courseId]);
        if (!$enrolId) {
            $this->connection->insert('mdl_enrol',$this->insertData('mdl_enrol',['enrol'=>'manual','status'=>0,'courseid'=>$courseId,'sortorder'=>0,'timecreated'=>$now,'timemodified'=>$now]));
            $enrolId=(int)$this->connection->lastInsertId();
        }
        $status=($e['status']??'')==='active'?0:1;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_user_enrolments WHERE enrolid=:e AND userid=:u',['e'=>(int)$enrolId,'u'=>$userId]);
        $data=['status'=>$status,'enrolid'=>(int)$enrolId,'userid'=>$userId,
            'timestart'=>isset($e['starts_at'])?strtotime((string)$e['starts_at']):$now,
            'timeend'=>isset($e['ends_at'])&&$e['ends_at']?strtotime((string)$e['ends_at']):2147483647,
            'modifierid'=>0,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_user_enrolments',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_user_enrolments',$this->insertData('mdl_user_enrolments',$data));
        return (int)$this->connection->lastInsertId();
    }
    public function syncAll(int $shopId): array {
        $counts=['courses'=>0,'enrolments'=>0,'activities'=>0,'skipped_activities'=>0,'grades'=>0,'quiz_attempts'=>0,'forum_posts'=>0,'assign_submissions'=>0,'question_attempts'=>0,'choice_responses'=>0,'feedback_responses'=>0,'glossary_entries'=>0,'wiki_pages'=>0,'data_entries'=>0,'workshop_submissions'=>0];
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_course FROM `{$this->prefix}pslms_course` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncCourse((int)$id); $counts['courses']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_enrolment FROM `{$this->prefix}pslms_enrolment` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncEnrolment((int)$id); $counts['enrolments']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_activity FROM `{$this->prefix}pslms_activity` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            if ($this->syncActivity((int)$id)>0) { $counts['activities']++; } else { $counts['skipped_activities']++; }
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_grade_grade FROM `{$this->prefix}pslms_grade_grade` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncGrade((int)$id); $counts['grades']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_quiz_attempt FROM `{$this->prefix}pslms_quiz_attempt` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncQuizAttempt((int)$id); $counts['quiz_attempts']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_forum_post FROM `{$this->prefix}pslms_forum_post` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncForumPost((int)$id); $counts['forum_posts']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_assign_submission FROM `{$this->prefix}pslms_assign_submission` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncAssignSubmission((int)$id); $counts['assign_submissions']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_quiz_answer FROM `{$this->prefix}pslms_quiz_answer` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncQuestionAttempt((int)$id); $counts['question_attempts']++;
        }
        foreach ($this->connection->fetchAllAssociative("SELECT activity_id,customer_id FROM `{$this->prefix}pslms_choice_response` WHERE id_shop=:s",['s'=>$shopId]) as $row) {
            $this->syncChoiceResponse($shopId,(int)$row['activity_id'],(int)$row['customer_id']); $counts['choice_responses']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_feedback_response FROM `{$this->prefix}pslms_feedback_response` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncFeedbackResponse((int)$id); $counts['feedback_responses']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_glossary_entry FROM `{$this->prefix}pslms_glossary_entry` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncGlossaryEntry((int)$id); $counts['glossary_entries']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_wiki_page FROM `{$this->prefix}pslms_wiki_page` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncWikiPage((int)$id); $counts['wiki_pages']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_data_entry FROM `{$this->prefix}pslms_data_entry` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncDataEntry((int)$id); $counts['data_entries']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_workshop_submission FROM `{$this->prefix}pslms_workshop_submission` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncWorkshopSubmission((int)$id); $counts['workshop_submissions']++;
        }
        return $counts;
    }

    /** Atividade grava na tabela mdl_<tipo> especifica e em mdl_course_modules. */
    public function syncActivity(int $pslmsActivityId): int {
        $a=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_activity` WHERE id_pslms_activity=:id",['id'=>$pslmsActivityId]);
        if (!$a) { throw new \DomainException('Activity not found.'); }
        $type=(string)$a['type'];
        $table='mdl_'.$type;
        // Nem todo tipo pslms tem tabela mdl_*: 'media' nao existe nas 501 tabelas do
        // Moodle 5.3. Sem esta guarda um unico curso com midia derrubava o syncAll
        // no meio, depois de gravar parte dos registros. Retorna 0 = ignorada.
        if (!$this->tableExists($table)) { return 0; }
        $courseId=$this->syncCourse((int)$a['course_id']); $now=time();
        $instanceId=$this->upsertByIdnumber($table,[
            'course'=>$courseId,'name'=>(string)$a['title'],'intro'=>(string)($a['summary']??''),
            'introformat'=>1,'timemodified'=>$now,'timecreated'=>$now,
        ],(string)$pslmsActivityId);
        $moduleId=$this->moduleId($type);
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_course_modules WHERE course=:c AND module=:m AND instance=:i',
            ['c'=>$courseId,'m'=>$moduleId,'i'=>$instanceId]);
        $data=['course'=>$courseId,'module'=>$moduleId,'instance'=>$instanceId,'section'=>0,'idnumber'=>(string)$pslmsActivityId,
            'added'=>$now,'visible'=>(int)($a['visible']??1),'visibleold'=>(int)($a['visible']??1),'groupmode'=>0,'groupingid'=>0];
        if ($existing) { $this->connection->update('mdl_course_modules',$this->onlyColumns('mdl_course_modules',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_course_modules',$this->insertData('mdl_course_modules',$data));
        return (int)$this->connection->lastInsertId();
    }
    /** Nota grava em mdl_grade_categories, mdl_grade_items e mdl_grade_grades. */
    public function syncGrade(int $pslmsGradeId): int {
        $g=$this->connection->fetchAssociative(
            "SELECT g.*, i.title, i.max_grade, i.course_id FROM `{$this->prefix}pslms_grade_grade` g JOIN `{$this->prefix}pslms_grade_item` i ON i.id_pslms_grade_item=g.item_id WHERE g.id_pslms_grade_grade=:id",
            ['id'=>$pslmsGradeId]);
        if (!$g) { throw new \DomainException('Grade not found.'); }
        $courseId=$this->syncCourse((int)$g['course_id']); $userId=$this->syncUser((int)$g['customer_id']); $now=time();
        $itemId=$this->connection->fetchOne('SELECT id FROM mdl_grade_items WHERE courseid=:c AND itemname=:n',['c'=>$courseId,'n'=>(string)$g['title']]);
        if (!$itemId) {
            $this->connection->insert('mdl_grade_items',$this->insertData('mdl_grade_items',[
                'courseid'=>$courseId,'itemname'=>(string)$g['title'],'itemtype'=>'manual','grademax'=>(float)$g['max_grade'],
                'grademin'=>0,'timecreated'=>$now,'timemodified'=>$now,
            ]));
            $itemId=(int)$this->connection->lastInsertId();
        }
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_grade_grades WHERE itemid=:i AND userid=:u',['i'=>(int)$itemId,'u'=>$userId]);
        $data=['itemid'=>(int)$itemId,'userid'=>$userId,'finalgrade'=>(float)$g['grade'],'feedback'=>(string)($g['feedback']??''),
            'timecreated'=>$now,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_grade_grades',$this->onlyColumns('mdl_grade_grades',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_grade_grades',$this->insertData('mdl_grade_grades',$data));
        return (int)$this->connection->lastInsertId();
    }
    /** Quiz e tentativa gravam em mdl_quiz e mdl_quiz_attempts. */
    public function syncQuizAttempt(int $pslmsAttemptId): int {
        $attempt=$this->connection->fetchAssociative(
            "SELECT at.*, q.title, q.course_id FROM `{$this->prefix}pslms_quiz_attempt` at JOIN `{$this->prefix}pslms_quiz` q ON q.id_pslms_quiz=at.quiz_id WHERE at.id_pslms_quiz_attempt=:id",
            ['id'=>$pslmsAttemptId]);
        if (!$attempt) { throw new \DomainException('Quiz attempt not found.'); }
        $courseId=$this->syncCourse((int)$attempt['course_id']); $userId=$this->syncUser((int)$attempt['customer_id']); $now=time();
        $quizId=$this->upsertByIdnumber('mdl_quiz',[
            'course'=>$courseId,'name'=>(string)$attempt['title'],'intro'=>'','timecreated'=>$now,'timemodified'=>$now,
        ],(string)$attempt['quiz_id']);
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_quiz_attempts WHERE quiz=:q AND userid=:u AND attempt=1',['q'=>$quizId,'u'=>$userId]);
        $data=['quiz'=>$quizId,'userid'=>$userId,'attempt'=>1,'uniqueid'=>0,'layout'=>'','currentpage'=>0,'preview'=>0,
            'state'=>($attempt['status']??'')==='graded'?'finished':'inprogress',
            'timestart'=>$now,'timefinish'=>$now,'timemodified'=>$now,'sumgrades'=>(float)($attempt['percent']??0)];
        if ($existing) { $this->connection->update('mdl_quiz_attempts',$this->onlyColumns('mdl_quiz_attempts',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_quiz_attempts',$this->insertData('mdl_quiz_attempts',$data));
        return (int)$this->connection->lastInsertId();
    }
    /** Forum grava em mdl_forum, mdl_forum_discussions e mdl_forum_posts quando ha topico/resposta. */
    public function syncForumActivity(int $pslmsActivityId): int {
        $this->syncActivity($pslmsActivityId);
        return $this->mappedId('mdl_forum',(string)$pslmsActivityId);
    }
    private function moduleId(string $type): int {
        $id=$this->connection->fetchOne('SELECT id FROM mdl_modules WHERE name=:n',['n'=>$type]);
        if ($id) { return (int)$id; }
        $this->connection->insert('mdl_modules',$this->insertData('mdl_modules',['name'=>$type,'visible'=>1]));
        return (int)$this->connection->lastInsertId();
    }
    /**
     * As tabelas mdl_<atividade>, mdl_quiz e mdl_question nao tem coluna idnumber,
     * entao a idempotencia usa tabela de mapa propria: (tabela mdl, id pslms) -> id mdl.
     * Sem isso cada sync inseria duplicado e as buscas por idnumber quebravam no banco real.
     */
    private function upsertByIdnumber(string $table,array $data,string $idnumber): int {
        $this->ensureIdMapTable();
        $existing=$this->connection->fetchOne(
            "SELECT mdl_id FROM `{$this->prefix}pslms_moodle_id_map` WHERE mdl_table=:t AND pslms_id=:i",
            ['t'=>$table,'i'=>$idnumber]);
        if ($existing) {
            $this->connection->update($table,$this->onlyColumns($table,$data),['id'=>(int)$existing]);
            return (int)$existing;
        }
        $this->connection->insert($table,$this->insertData($table,$data));
        $id=(int)$this->connection->lastInsertId();
        $this->connection->insert($this->prefix.'pslms_moodle_id_map',
            ['mdl_table'=>$table,'pslms_id'=>$idnumber,'mdl_id'=>$id]);
        return $id;
    }
    private function mappedId(string $table,string $idnumber): int {
        $this->ensureIdMapTable();
        return (int)($this->connection->fetchOne(
            "SELECT mdl_id FROM `{$this->prefix}pslms_moodle_id_map` WHERE mdl_table=:t AND pslms_id=:i",
            ['t'=>$table,'i'=>$idnumber]) ?: 0);
    }
    private bool $idMapReady=false;
    private function ensureIdMapTable(): void {
        if ($this->idMapReady) { return; }
        $this->connection->executeStatement(
            "CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_moodle_id_map` ("
            ."`mdl_table` VARCHAR(64) NOT NULL, `pslms_id` VARCHAR(64) NOT NULL, `mdl_id` BIGINT UNSIGNED NOT NULL, "
            ."PRIMARY KEY (`mdl_table`,`pslms_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->idMapReady=true;
    }
    private function onlyColumns(string $table,array $data): array {
        return array_intersect_key($data,array_flip($this->columns($table)));
    }
    /**
     * Dados para INSERT: filtra colunas inexistentes e preenche as NOT NULL sem
     * DEFAULT que o payload nao traz (ex.: mdl_course.lang, mdl_user.city,
     * mdl_quiz.preferredbehaviour, mdl_url.externalurl). O schema portado mantem
     * o NOT NULL do Moodle sem default, entao em sql_mode strict (padrao MySQL/
     * MariaDB) omitir qualquer uma derruba o insert. Nao usar em UPDATE, onde
     * preencher sobrescreveria valor existente com vazio.
     */
    private function insertData(string $table,array $data): array {
        $data=$this->onlyColumns($table,$data);
        foreach ($this->requiredColumns($table) as $column=>$dataType) {
            if (!array_key_exists($column,$data)) {
                $data[$column]=in_array($dataType,['int','bigint','smallint','tinyint','mediumint','decimal','float','double'],true)?0:'';
            }
        }
        return $data;
    }
    /** @var array<string,array<string,string>> */
    private array $requiredCache=[];
    /** @return array<string,string> coluna NOT NULL sem default => DATA_TYPE */
    private function requiredColumns(string $table): array {
        if (!isset($this->requiredCache[$table])) {
            $rows=$this->connection->fetchAllAssociative(
                "SELECT COLUMN_NAME, DATA_TYPE FROM information_schema.COLUMNS "
                ."WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t "
                ."AND IS_NULLABLE = 'NO' AND COLUMN_DEFAULT IS NULL AND EXTRA NOT LIKE '%auto_increment%'",
                ['t'=>$table]);
            $this->requiredCache[$table]=array_column($rows,'DATA_TYPE','COLUMN_NAME');
        }
        return $this->requiredCache[$table];
    }
    /** @var array<string,bool> */
    private array $tableExistsCache=[];
    private function tableExists(string $table): bool {
        if (!isset($this->tableExistsCache[$table])) {
            $this->tableExistsCache[$table]=(bool)$this->connection->fetchOne(
                'SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t',['t'=>$table]);
        }
        return $this->tableExistsCache[$table];
    }
    private function columns(string $table): array {
        return $this->connection->fetchFirstColumn(
            'SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t',['t'=>$table]);
    }

    /** Post de forum grava em mdl_forum_discussions e mdl_forum_posts. */
    public function syncForumPost(int $pslmsPostId): int {
        $post=$this->connection->fetchAssociative(
            "SELECT p.*, t.subject, t.course_id FROM `{$this->prefix}pslms_forum_post` p JOIN `{$this->prefix}pslms_forum_topic` t ON t.id_pslms_forum_topic=p.topic_id WHERE p.id_pslms_forum_post=:id",
            ['id'=>$pslmsPostId]);
        if (!$post) { throw new \DomainException('Forum post not found.'); }
        $forumId=$this->syncForumActivity((int)$post['activity_id']);
        $courseId=$this->syncCourse((int)$post['course_id']); $userId=$this->syncUser((int)$post['customer_id']); $now=time();
        $discussionId=$this->connection->fetchOne('SELECT id FROM mdl_forum_discussions WHERE forum=:f AND name=:n',['f'=>$forumId,'n'=>(string)$post['subject']]);
        if (!$discussionId) {
            $this->connection->insert('mdl_forum_discussions',$this->insertData('mdl_forum_discussions',[
                'course'=>$courseId,'forum'=>$forumId,'name'=>(string)$post['subject'],'firstpost'=>0,'userid'=>$userId,
                'groupid'=>-1,'assessed'=>0,'timemodified'=>$now,'usermodified'=>$userId,'timestart'=>0,'timeend'=>0,'pinned'=>0,
            ]));
            $discussionId=(int)$this->connection->lastInsertId();
        }
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_forum_posts WHERE discussion=:d AND userid=:u AND subject=:s',
            ['d'=>(int)$discussionId,'u'=>$userId,'s'=>(string)$post['subject']]);
        $data=['discussion'=>(int)$discussionId,'parent'=>0,'userid'=>$userId,'created'=>$now,'modified'=>$now,
            'mailed'=>0,'subject'=>(string)$post['subject'],'message'=>(string)$post['message'],'messageformat'=>1,
            'messagetrust'=>0,'attachment'=>'','totalscore'=>0,'mailnow'=>0,'deleted'=>0,'privatereplyto'=>0];
        if ($existing) { $this->connection->update('mdl_forum_posts',$this->onlyColumns('mdl_forum_posts',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_forum_posts',$this->insertData('mdl_forum_posts',$data));
        $postId=(int)$this->connection->lastInsertId();
        $this->connection->update('mdl_forum_discussions',['firstpost'=>$postId],['id'=>(int)$discussionId]);
        return $postId;
    }
    /** Submissao de tarefa grava em mdl_assign_submission e nota em mdl_assign_grades. */
    public function syncAssignSubmission(int $pslmsSubmissionId): int {
        $s=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_assign_submission` WHERE id_pslms_assign_submission=:id",['id'=>$pslmsSubmissionId]);
        if (!$s) { throw new \DomainException('Assign submission not found.'); }
        $this->syncActivity((int)$s['activity_id']);
        $assignId=$this->mappedId('mdl_assign',(string)$s['activity_id']);
        $userId=$this->syncUser((int)$s['customer_id']); $now=time();
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_assign_submission WHERE assignment=:a AND userid=:u AND latest=1',
            ['a'=>(int)$assignId,'u'=>$userId]);
        $data=['assignment'=>(int)$assignId,'userid'=>$userId,'timecreated'=>$now,'timemodified'=>$now,'status'=>(string)$s['status'],
            'groupid'=>0,'attemptnumber'=>0,'latest'=>1];
        if ($existing) { $this->connection->update('mdl_assign_submission',$this->onlyColumns('mdl_assign_submission',$data),['id'=>(int)$existing]); $id=(int)$existing; }
        else { $this->connection->insert('mdl_assign_submission',$this->insertData('mdl_assign_submission',$data)); $id=(int)$this->connection->lastInsertId(); }
        if (($s['grade']??null)!==null) {
            $gradeExisting=$this->connection->fetchOne('SELECT id FROM mdl_assign_grades WHERE assignment=:a AND userid=:u AND attemptnumber=0',
                ['a'=>(int)$assignId,'u'=>$userId]);
            $grade=['assignment'=>(int)$assignId,'userid'=>$userId,'timecreated'=>$now,'timemodified'=>$now,'grader'=>0,
                'grade'=>(float)$s['grade'],'attemptnumber'=>0];
            if ($gradeExisting) { $this->connection->update('mdl_assign_grades',$this->onlyColumns('mdl_assign_grades',$grade),['id'=>(int)$gradeExisting]); }
            else { $this->connection->insert('mdl_assign_grades',$this->insertData('mdl_assign_grades',$grade)); }
        }
        return $id;
    }
    /** Resposta de questao grava em mdl_question_attempts e mdl_question_attempt_steps. */
    public function syncQuestionAttempt(int $pslmsAnswerId): int {
        $answer=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_quiz_answer` WHERE id_pslms_quiz_answer=:id",['id'=>$pslmsAnswerId]);
        if (!$answer) { throw new \DomainException('Quiz answer not found.'); }
        $quizAttemptId=$this->syncQuizAttempt((int)$answer['attempt_id']); $now=time();
        $questionId=$this->upsertByIdnumber('mdl_question',[
            'category'=>0,'parent'=>0,'name'=>'pslms-question-'.$answer['question_id'],'questiontext'=>'','questiontextformat'=>1,
            'generalfeedback'=>'','generalfeedbackformat'=>1,'defaultmark'=>1,'penalty'=>0,'qtype'=>'multichoice','length'=>1,
            'stamp'=>'pslms','version'=>'pslms','hidden'=>0,'timecreated'=>$now,'timemodified'=>$now,'createdby'=>0,'modifiedby'=>0,
        ],(string)$answer['question_id']);
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_question_attempts WHERE questionusageid=:u AND questionid=:q',
            ['u'=>$quizAttemptId,'q'=>$questionId]);
        $data=['questionusageid'=>$quizAttemptId,'slot'=>1,'behaviour'=>'deferredfeedback','questionid'=>$questionId,
            'variant'=>1,'maxmark'=>1,'minfraction'=>0,'maxfraction'=>1,'flagged'=>0,
            'questionsummary'=>'','rightanswer'=>'','responsesummary'=>(string)($answer['answer_json']??''),'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_question_attempts',$this->onlyColumns('mdl_question_attempts',$data),['id'=>(int)$existing]); $id=(int)$existing; }
        else { $this->connection->insert('mdl_question_attempts',$this->insertData('mdl_question_attempts',$data)); $id=(int)$this->connection->lastInsertId(); }
        $stepExisting=$this->connection->fetchOne('SELECT id FROM mdl_question_attempt_steps WHERE questionattemptid=:a AND sequencenumber=0',['a'=>$id]);
        $step=['questionattemptid'=>$id,'sequencenumber'=>0,'state'=>'complete','fraction'=>(float)($answer['fraction']??0),
            'timecreated'=>$now,'userid'=>0];
        if ($stepExisting) { $this->connection->update('mdl_question_attempt_steps',$this->onlyColumns('mdl_question_attempt_steps',$step),['id'=>(int)$stepExisting]); }
        else { $this->connection->insert('mdl_question_attempt_steps',$this->insertData('mdl_question_attempt_steps',$step)); }
        return $id;
    }

    public function syncChoiceResponse(int $shopId,int $activityId,int $customerId): int {
        $r=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_choice_response` WHERE id_shop=:s AND activity_id=:a AND customer_id=:c",
            ['s'=>$shopId,'a'=>$activityId,'c'=>$customerId]);
        if (!$r) { throw new \DomainException('Choice response not found.'); }
        $this->syncActivity($activityId);
        $choiceId=$this->mappedId('mdl_choice',(string)$activityId);
        $userId=$this->syncUser($customerId); $now=time();
        $optionId=$this->connection->fetchOne('SELECT id FROM mdl_choice_options WHERE choiceid=:c ORDER BY id LIMIT 1 OFFSET '.(int)$r['option_index'],['c'=>$choiceId]);
        if (!$optionId) {
            $this->connection->insert('mdl_choice_options',$this->insertData('mdl_choice_options',[
                'choiceid'=>$choiceId,'text'=>'Option '.((int)$r['option_index']+1),'maxanswers'=>0,'timemodified'=>$now,
            ]));
            $optionId=(int)$this->connection->lastInsertId();
        }
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_choice_answers WHERE choiceid=:c AND userid=:u',['c'=>$choiceId,'u'=>$userId]);
        $data=['choiceid'=>$choiceId,'optionid'=>(int)$optionId,'userid'=>$userId,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_choice_answers',$this->onlyColumns('mdl_choice_answers',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_choice_answers',$this->insertData('mdl_choice_answers',$data));
        return (int)$this->connection->lastInsertId();
    }
    public function syncFeedbackResponse(int $pslmsResponseId): int {
        $r=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_feedback_response` WHERE id_pslms_feedback_response=:id",['id'=>$pslmsResponseId]);
        if (!$r) { throw new \DomainException('Feedback response not found.'); }
        $this->syncActivity((int)$r['activity_id']);
        $feedbackId=$this->mappedId('mdl_feedback',(string)$r['activity_id']);
        $userId=$this->syncUser((int)$r['customer_id']); $now=time();
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_feedback_completed WHERE feedback=:f AND userid=:u',['f'=>$feedbackId,'u'=>$userId]);
        $data=['feedback'=>$feedbackId,'userid'=>$userId,'timemodified'=>$now,'anonymous_response'=>0,'courseid'=>$this->syncCourse((int)$r['course_id'])];
        if ($existing) { $completedId=(int)$existing; $this->connection->update('mdl_feedback_completed',$this->onlyColumns('mdl_feedback_completed',$data),['id'=>$completedId]); }
        else { $this->connection->insert('mdl_feedback_completed',$this->insertData('mdl_feedback_completed',$data)); $completedId=(int)$this->connection->lastInsertId(); }
        $itemId=$this->connection->fetchOne('SELECT id FROM mdl_feedback_item WHERE feedback=:f ORDER BY id LIMIT 1',['f'=>$feedbackId]);
        if (!$itemId) {
            $this->connection->insert('mdl_feedback_item',$this->insertData('mdl_feedback_item',[
                'feedback'=>$feedbackId,'template'=>0,'name'=>'Response','label'=>'','typ'=>'textarea','hasvalue'=>1,'position'=>1,'required'=>0,
            ]));
            $itemId=(int)$this->connection->lastInsertId();
        }
        $valueExisting=$this->connection->fetchOne('SELECT id FROM mdl_feedback_value WHERE completed=:c AND item=:i',['c'=>$completedId,'i'=>(int)$itemId]);
        $value=['course_id'=>$this->syncCourse((int)$r['course_id']),'completed'=>$completedId,'item'=>(int)$itemId,'value'=>(string)$r['answers_json']];
        if ($valueExisting) { $this->connection->update('mdl_feedback_value',$this->onlyColumns('mdl_feedback_value',$value),['id'=>(int)$valueExisting]); }
        else { $this->connection->insert('mdl_feedback_value',$this->insertData('mdl_feedback_value',$value)); }
        return $completedId;
    }
    public function syncGlossaryEntry(int $pslmsEntryId): int {
        $e=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_glossary_entry` WHERE id_pslms_glossary_entry=:id",['id'=>$pslmsEntryId]);
        if (!$e) { throw new \DomainException('Glossary entry not found.'); }
        $this->syncActivity((int)$e['activity_id']);
        $glossaryId=$this->mappedId('mdl_glossary',(string)$e['activity_id']);
        $userId=$e['customer_id']?$this->syncUser((int)$e['customer_id']):0; $now=time();
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_glossary_entries WHERE glossaryid=:g AND concept=:c',['g'=>$glossaryId,'c'=>(string)$e['term']]);
        $data=['glossaryid'=>$glossaryId,'userid'=>$userId,'concept'=>(string)$e['term'],'definition'=>(string)$e['definition'],
            'definitionformat'=>1,'definitiontrust'=>0,'attachment'=>'','timecreated'=>$now,'timemodified'=>$now,
            'teacherentry'=>0,'sourceglossaryid'=>0,'usedynalink'=>1,'casesensitive'=>0,'fullmatch'=>1,'approved'=>(int)$e['approved']];
        if ($existing) { $this->connection->update('mdl_glossary_entries',$this->onlyColumns('mdl_glossary_entries',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_glossary_entries',$this->insertData('mdl_glossary_entries',$data));
        return (int)$this->connection->lastInsertId();
    }
    public function syncWikiPage(int $pslmsPageId): int {
        $page=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_wiki_page` WHERE id_pslms_wiki_page=:id",['id'=>$pslmsPageId]);
        if (!$page) { throw new \DomainException('Wiki page not found.'); }
        $this->syncActivity((int)$page['activity_id']);
        $wikiId=$this->mappedId('mdl_wiki',(string)$page['activity_id']);
        $now=time();
        $subwikiId=$this->connection->fetchOne('SELECT id FROM mdl_wiki_subwikis WHERE wikiid=:w',['w'=>$wikiId]);
        if (!$subwikiId) {
            $this->connection->insert('mdl_wiki_subwikis',$this->insertData('mdl_wiki_subwikis',['wikiid'=>$wikiId,'groupid'=>0,'userid'=>0]));
            $subwikiId=(int)$this->connection->lastInsertId();
        }
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_wiki_pages WHERE subwikiid=:s AND title=:t',['s'=>(int)$subwikiId,'t'=>(string)$page['title']]);
        $data=['subwikiid'=>(int)$subwikiId,'title'=>(string)$page['title'],'cachedcontent'=>(string)$page['content'],
            'timecreated'=>$now,'timemodified'=>$now,'timerendered'=>$now,'userid'=>0,'pageviews'=>0,'readonly'=>0];
        if ($existing) { $pageId=(int)$existing; $this->connection->update('mdl_wiki_pages',$this->onlyColumns('mdl_wiki_pages',$data),['id'=>$pageId]); }
        else { $this->connection->insert('mdl_wiki_pages',$this->insertData('mdl_wiki_pages',$data)); $pageId=(int)$this->connection->lastInsertId(); }
        $versionExisting=$this->connection->fetchOne('SELECT id FROM mdl_wiki_versions WHERE pageid=:p AND version=:v',['p'=>$pageId,'v'=>(int)$page['version']]);
        $version=['pageid'=>$pageId,'content'=>(string)$page['content'],'contentformat'=>1,'version'=>(int)$page['version'],'timecreated'=>$now,'userid'=>0];
        if ($versionExisting) { $this->connection->update('mdl_wiki_versions',$this->onlyColumns('mdl_wiki_versions',$version),['id'=>(int)$versionExisting]); }
        else { $this->connection->insert('mdl_wiki_versions',$this->insertData('mdl_wiki_versions',$version)); }
        return $pageId;
    }
    public function syncDataEntry(int $pslmsEntryId): int {
        $e=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_data_entry` WHERE id_pslms_data_entry=:id",['id'=>$pslmsEntryId]);
        if (!$e) { throw new \DomainException('Data entry not found.'); }
        $this->syncActivity((int)$e['activity_id']);
        $dataId=$this->mappedId('mdl_data',(string)$e['activity_id']);
        $userId=$this->syncUser((int)$e['customer_id']); $now=time();
        $fieldId=$this->connection->fetchOne('SELECT id FROM mdl_data_fields WHERE dataid=:d ORDER BY id LIMIT 1',['d'=>$dataId]);
        if (!$fieldId) {
            $this->connection->insert('mdl_data_fields',$this->insertData('mdl_data_fields',[
                'dataid'=>$dataId,'type'=>'textarea','name'=>'values','description'=>'','required'=>0,'param1'=>'','param2'=>'','param3'=>'','param4'=>'','param5'=>'',
            ]));
            $fieldId=(int)$this->connection->lastInsertId();
        }
        $recordExisting=$this->connection->fetchOne('SELECT id FROM mdl_data_records WHERE dataid=:d AND userid=:u',['d'=>$dataId,'u'=>$userId]);
        $record=['dataid'=>$dataId,'userid'=>$userId,'groupid'=>0,'timecreated'=>$now,'timemodified'=>$now,'approved'=>(int)$e['approved']];
        if ($recordExisting) { $recordId=(int)$recordExisting; $this->connection->update('mdl_data_records',$this->onlyColumns('mdl_data_records',$record),['id'=>$recordId]); }
        else { $this->connection->insert('mdl_data_records',$this->insertData('mdl_data_records',$record)); $recordId=(int)$this->connection->lastInsertId(); }
        $contentExisting=$this->connection->fetchOne('SELECT id FROM mdl_data_content WHERE recordid=:r AND fieldid=:f',['r'=>$recordId,'f'=>(int)$fieldId]);
        $content=['recordid'=>$recordId,'fieldid'=>(int)$fieldId,'content'=>(string)$e['values_json']];
        if ($contentExisting) { $this->connection->update('mdl_data_content',$this->onlyColumns('mdl_data_content',$content),['id'=>(int)$contentExisting]); }
        else { $this->connection->insert('mdl_data_content',$this->insertData('mdl_data_content',$content)); }
        return $recordId;
    }
    public function syncWorkshopSubmission(int $pslmsSubmissionId): int {
        $s=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_workshop_submission` WHERE id_pslms_workshop_submission=:id",['id'=>$pslmsSubmissionId]);
        if (!$s) { throw new \DomainException('Workshop submission not found.'); }
        $this->syncActivity((int)$s['activity_id']);
        $workshopId=$this->mappedId('mdl_workshop',(string)$s['activity_id']);
        $userId=$this->syncUser((int)$s['customer_id']); $now=time();
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_workshop_submissions WHERE workshopid=:w AND authorid=:u',['w'=>$workshopId,'u'=>$userId]);
        $data=['workshopid'=>$workshopId,'authorid'=>$userId,'timecreated'=>$now,'timemodified'=>$now,'title'=>(string)$s['title'],
            'content'=>(string)($s['content']??''),'contentformat'=>1,'contenttrust'=>0,'attachment'=>'','example'=>0,'published'=>0,'grade'=>null,'gradeover'=>null,'feedbackauthor'=>'','feedbackauthorformat'=>0,'feedbackreviewer'=>0,'late'=>0];
        if ($existing) { $submissionId=(int)$existing; $this->connection->update('mdl_workshop_submissions',$this->onlyColumns('mdl_workshop_submissions',$data),['id'=>$submissionId]); }
        else { $this->connection->insert('mdl_workshop_submissions',$this->insertData('mdl_workshop_submissions',$data)); $submissionId=(int)$this->connection->lastInsertId(); }
        foreach ($this->connection->fetchAllAssociative("SELECT * FROM `{$this->prefix}pslms_workshop_assessment` WHERE submission_id=:s",['s'=>$pslmsSubmissionId]) as $assessment) {
            $reviewerId=$this->syncUser((int)$assessment['reviewer_id']);
            $assessmentExisting=$this->connection->fetchOne('SELECT id FROM mdl_workshop_assessments WHERE submissionid=:s AND reviewerid=:r',
                ['s'=>$submissionId,'r'=>$reviewerId]);
            $row=['submissionid'=>$submissionId,'reviewerid'=>$reviewerId,'weight'=>1,'timecreated'=>$now,'timemodified'=>$now,
                'grade'=>(float)$assessment['grade'],'gradinggrade'=>null,'feedbackauthor'=>(string)($assessment['feedback']??''),'feedbackauthorformat'=>1];
            if ($assessmentExisting) { $this->connection->update('mdl_workshop_assessments',$this->onlyColumns('mdl_workshop_assessments',$row),['id'=>(int)$assessmentExisting]); }
            else { $this->connection->insert('mdl_workshop_assessments',$this->insertData('mdl_workshop_assessments',$row)); }
        }
        return $submissionId;
    }
}
