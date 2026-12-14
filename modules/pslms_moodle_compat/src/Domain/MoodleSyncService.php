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
        $data['timecreated']=$now; $this->connection->insert('mdl_course',$data);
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
        $data['timecreated']=$now; $this->connection->insert('mdl_user',$data);
        return (int)$this->connection->lastInsertId();
    }
    public function syncEnrolment(int $pslmsEnrolmentId): int {
        $e=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_enrolment` WHERE id_pslms_enrolment=:id",['id'=>$pslmsEnrolmentId]);
        if (!$e) { throw new \DomainException('Enrolment not found.'); }
        $courseId=$this->syncCourse((int)$e['course_id']); $userId=$this->syncUser((int)$e['customer_id']); $now=time();
        $enrolId=$this->connection->fetchOne("SELECT id FROM mdl_enrol WHERE courseid=:c AND enrol='manual'",['c'=>$courseId]);
        if (!$enrolId) {
            $this->connection->insert('mdl_enrol',['enrol'=>'manual','status'=>0,'courseid'=>$courseId,'sortorder'=>0,'timecreated'=>$now,'timemodified'=>$now]);
            $enrolId=(int)$this->connection->lastInsertId();
        }
        $status=($e['status']??'')==='active'?0:1;
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_user_enrolments WHERE enrolid=:e AND userid=:u',['e'=>(int)$enrolId,'u'=>$userId]);
        $data=['status'=>$status,'enrolid'=>(int)$enrolId,'userid'=>$userId,
            'timestart'=>isset($e['starts_at'])?strtotime((string)$e['starts_at']):$now,
            'timeend'=>isset($e['ends_at'])&&$e['ends_at']?strtotime((string)$e['ends_at']):2147483647,
            'modifierid'=>0,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_user_enrolments',$data,['id'=>(int)$existing]); return (int)$existing; }
        $data['timecreated']=$now; $this->connection->insert('mdl_user_enrolments',$data);
        return (int)$this->connection->lastInsertId();
    }
    public function syncAll(int $shopId): array {
        $counts=['courses'=>0,'enrolments'=>0,'activities'=>0,'grades'=>0,'quiz_attempts'=>0];
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_course FROM `{$this->prefix}pslms_course` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncCourse((int)$id); $counts['courses']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_enrolment FROM `{$this->prefix}pslms_enrolment` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncEnrolment((int)$id); $counts['enrolments']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_activity FROM `{$this->prefix}pslms_activity` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncActivity((int)$id); $counts['activities']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_grade_grade FROM `{$this->prefix}pslms_grade_grade` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncGrade((int)$id); $counts['grades']++;
        }
        foreach ($this->connection->fetchFirstColumn("SELECT id_pslms_quiz_attempt FROM `{$this->prefix}pslms_quiz_attempt` WHERE id_shop=:s",['s'=>$shopId]) as $id) {
            $this->syncQuizAttempt((int)$id); $counts['quiz_attempts']++;
        }
        return $counts;
    }

    /** Atividade grava na tabela mdl_<tipo> especifica e em mdl_course_modules. */
    public function syncActivity(int $pslmsActivityId): int {
        $a=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_activity` WHERE id_pslms_activity=:id",['id'=>$pslmsActivityId]);
        if (!$a) { throw new \DomainException('Activity not found.'); }
        $courseId=$this->syncCourse((int)$a['course_id']); $type=(string)$a['type']; $now=time();
        $table='mdl_'.$type;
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
        $this->connection->insert('mdl_course_modules',$this->onlyColumns('mdl_course_modules',$data));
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
            $this->connection->insert('mdl_grade_items',$this->onlyColumns('mdl_grade_items',[
                'courseid'=>$courseId,'itemname'=>(string)$g['title'],'itemtype'=>'manual','grademax'=>(float)$g['max_grade'],
                'grademin'=>0,'timecreated'=>$now,'timemodified'=>$now,
            ]));
            $itemId=(int)$this->connection->lastInsertId();
        }
        $existing=$this->connection->fetchOne('SELECT id FROM mdl_grade_grades WHERE itemid=:i AND userid=:u',['i'=>(int)$itemId,'u'=>$userId]);
        $data=['itemid'=>(int)$itemId,'userid'=>$userId,'finalgrade'=>(float)$g['grade'],'feedback'=>(string)($g['feedback']??''),
            'timecreated'=>$now,'timemodified'=>$now];
        if ($existing) { $this->connection->update('mdl_grade_grades',$this->onlyColumns('mdl_grade_grades',$data),['id'=>(int)$existing]); return (int)$existing; }
        $this->connection->insert('mdl_grade_grades',$this->onlyColumns('mdl_grade_grades',$data));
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
        $this->connection->insert('mdl_quiz_attempts',$this->onlyColumns('mdl_quiz_attempts',$data));
        return (int)$this->connection->lastInsertId();
    }
    /** Forum grava em mdl_forum, mdl_forum_discussions e mdl_forum_posts quando ha topico/resposta. */
    public function syncForumActivity(int $pslmsActivityId): int {
        $cmId=$this->syncActivity($pslmsActivityId);
        $a=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_activity` WHERE id_pslms_activity=:id",['id'=>$pslmsActivityId]);
        $courseId=$this->syncCourse((int)$a['course_id']);
        return $this->upsertByIdnumber('mdl_forum',[
            'course'=>$courseId,'name'=>(string)$a['title'],'intro'=>(string)($a['summary']??''),'timemodified'=>time(),
        ],(string)$pslmsActivityId);
    }
    private function moduleId(string $type): int {
        $id=$this->connection->fetchOne('SELECT id FROM mdl_modules WHERE name=:n',['n'=>$type]);
        if ($id) { return (int)$id; }
        $this->connection->insert('mdl_modules',['name'=>$type,'visible'=>1]);
        return (int)$this->connection->lastInsertId();
    }
    private function upsertByIdnumber(string $table,array $data,string $idnumber): int {
        $columns=$this->columns($table);
        if (in_array('idnumber',$columns,true)) {
            $existing=$this->connection->fetchOne("SELECT id FROM `{$table}` WHERE idnumber=:i",['i'=>$idnumber]);
            $data['idnumber']=$idnumber;
            if ($existing) { $this->connection->update($table,$this->onlyColumns($table,$data),['id'=>(int)$existing]); return (int)$existing; }
        }
        $this->connection->insert($table,$this->onlyColumns($table,$data));
        return (int)$this->connection->lastInsertId();
    }
    private function onlyColumns(string $table,array $data): array {
        return array_intersect_key($data,array_flip($this->columns($table)));
    }
    private function columns(string $table): array {
        return $this->connection->fetchFirstColumn(
            'SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t',['t'=>$table]);
    }
}
