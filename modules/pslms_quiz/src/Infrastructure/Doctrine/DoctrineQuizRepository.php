<?php
declare(strict_types=1);
namespace Pslms\Quiz\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Quiz\Domain\Answer;
use Pslms\Quiz\Domain\Attempt;
use Pslms\Quiz\Domain\Question;
use Pslms\Quiz\Domain\Quiz;
use Pslms\Quiz\Domain\Port\QuizRepositoryInterface;
final class DoctrineQuizRepository implements QuizRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveCategory(int $shopId,int $courseId,string $title): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_qbank_category',['id_shop'=>$shopId,'course_id'=>$courseId,'title'=>$title,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function categories(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_qbank_category WHERE id_shop=? AND course_id=? ORDER BY title',[$shopId,$courseId]);
        return array_map(fn(array $r):array=>['id'=>(int)$r['id_pslms_qbank_category'],'course_id'=>(int)$r['course_id'],'title'=>(string)$r['title']],$rows);
    }
    public function saveQuestion(Question $q): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_qbank_question',['id_shop'=>$q->shopId,'course_id'=>$q->courseId,'category_id'=>$q->categoryId,'type'=>$q->type,'title'=>$q->title,'question_text'=>$q->questionText,'options_json'=>json_encode($q->options,JSON_THROW_ON_ERROR),'correct_json'=>json_encode($q->correct,JSON_THROW_ON_ERROR),'default_mark'=>$q->defaultMark,'feedback'=>$q->feedback,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findQuestion(int $shopId,int $questionId): ?Question {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_qbank_question WHERE id_shop=? AND id_pslms_qbank_question=?',[$shopId,$questionId]);
        return $row===false?null:$this->hydrateQuestion($row);
    }
    public function questions(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_qbank_question WHERE id_shop=? AND course_id=? ORDER BY title',[$shopId,$courseId]);
        return array_map(fn(array $r):Question=>$this->hydrateQuestion($r),$rows);
    }
    public function saveQuiz(Quiz $q): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_quiz',['id_shop'=>$q->shopId,'course_id'=>$q->courseId,'section_id'=>$q->sectionId,'title'=>$q->title,'intro'=>$q->intro,'time_limit_minutes'=>$q->timeLimitMinutes,'max_attempts'=>$q->maxAttempts,'pass_percent'=>$q->passPercent,'grade_method'=>$q->gradeMethod,'shuffle_questions'=>$q->shuffleQuestions?1:0,'visible'=>$q->visible?1:0,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findQuiz(int $shopId,int $quizId): ?Quiz {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_quiz WHERE id_shop=? AND id_pslms_quiz=?',[$shopId,$quizId]);
        return $row===false?null:$this->hydrateQuiz($row);
    }
    public function quizzes(int $shopId,int $courseId,bool $onlyVisible=false): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_quiz WHERE id_shop=? AND course_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY section_id,id_pslms_quiz',[$shopId,$courseId]);
        return array_map(fn(array $r):Quiz=>$this->hydrateQuiz($r),$rows);
    }
    public function addQuestionToQuiz(int $shopId,int $quizId,int $questionId,float $mark,int $position): void {
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_quiz_question (id_shop,quiz_id,question_id,position,mark) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE position=VALUES(position),mark=VALUES(mark)',[$shopId,$quizId,$questionId,$position,$mark]);
    }
    public function quizQuestions(int $shopId,int $quizId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT qq.mark,qq.position,q.* FROM '._DB_PREFIX_.'pslms_quiz_question qq JOIN '._DB_PREFIX_.'pslms_qbank_question q ON q.id_pslms_qbank_question=qq.question_id AND q.id_shop=qq.id_shop WHERE qq.id_shop=? AND qq.quiz_id=? ORDER BY qq.position,qq.question_id',[$shopId,$quizId]);
        return array_map(fn(array $r):array=>['question'=>$this->hydrateQuestion($r),'mark'=>(float)$r['mark'],'position'=>(int)$r['position']],$rows);
    }
    public function saveAttempt(Attempt $a): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $data=['id_shop'=>$a->shopId,'quiz_id'=>$a->quizId,'course_id'=>$a->courseId,'customer_id'=>$a->customerId,'attempt_number'=>$a->attemptNumber,'status'=>$a->status,'started_at'=>$a->startedAt?->format('Y-m-d H:i:s'),'submitted_at'=>$a->submittedAt?->format('Y-m-d H:i:s'),'grade'=>$a->grade,'max_grade'=>$a->maxGrade,'percent'=>$a->percent,'question_order_json'=>json_encode($a->questionOrder,JSON_THROW_ON_ERROR),'updated_at'=>$now];
        if ($a->id===null) { $data['created_at']=$now; $this->connection->insert(_DB_PREFIX_.'pslms_quiz_attempt',$data); return (int)$this->connection->lastInsertId(); }
        $this->connection->update(_DB_PREFIX_.'pslms_quiz_attempt',$data,['id_shop'=>$a->shopId,'id_pslms_quiz_attempt'=>$a->id]);
        return $a->id;
    }
    public function findAttempt(int $shopId,int $attemptId): ?Attempt {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_quiz_attempt WHERE id_shop=? AND id_pslms_quiz_attempt=?',[$shopId,$attemptId]);
        return $row===false?null:$this->hydrateAttempt($row);
    }
    public function openAttempt(int $shopId,int $quizId,int $customerId): ?Attempt {
        $row=$this->connection->fetchAssociative("SELECT * FROM "._DB_PREFIX_."pslms_quiz_attempt WHERE id_shop=? AND quiz_id=? AND customer_id=? AND status='in_progress' ORDER BY attempt_number DESC",[$shopId,$quizId,$customerId]);
        return $row===false?null:$this->hydrateAttempt($row);
    }
    public function attempts(int $shopId,int $quizId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_quiz_attempt WHERE id_shop=? AND quiz_id=? AND customer_id=? ORDER BY attempt_number',[$shopId,$quizId,$customerId]);
        return array_map(fn(array $r):Attempt=>$this->hydrateAttempt($r),$rows);
    }
    public function saveAnswer(Answer $a): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_quiz_answer (id_shop,attempt_id,question_id,answer_json,mark_awarded,graded,feedback,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE answer_json=VALUES(answer_json),mark_awarded=VALUES(mark_awarded),graded=VALUES(graded),feedback=VALUES(feedback),updated_at=VALUES(updated_at)',[$a->shopId,$a->attemptId,$a->questionId,json_encode($a->answer,JSON_THROW_ON_ERROR),$a->markAwarded,$a->graded?1:0,$a->feedback,$now,$now]);
    }
    public function answers(int $shopId,int $attemptId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_quiz_answer WHERE id_shop=? AND attempt_id=?',[$shopId,$attemptId]);
        $indexed=[];
        foreach ($rows as $r) {
            $answer=json_decode((string)($r['answer_json']??'[]'),true);
            $indexed[(int)$r['question_id']]=new Answer((int)$r['id_shop'],(int)$r['attempt_id'],(int)$r['question_id'],is_array($answer)?$answer:[],(float)$r['mark_awarded'],(bool)$r['graded'],(string)($r['feedback']??''),(int)$r['id_pslms_quiz_answer']);
        }
        return $indexed;
    }
    public function gradeEssayAnswer(int $shopId,int $attemptId,int $questionId,float $markAwarded,string $feedback): void {
        $this->connection->update(_DB_PREFIX_.'pslms_quiz_answer',['mark_awarded'=>$markAwarded,'graded'=>1,'feedback'=>$feedback,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'attempt_id'=>$attemptId,'question_id'=>$questionId]);
    }
    public function courseIdBySlug(int $shopId,string $slug): ?int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course'")===false) { return null; }
        $id=$this->connection->fetchOne('SELECT id_pslms_course FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $id===false?null:(int)$id;
    }
    private function hydrateQuestion(array $r): Question {
        $options=json_decode((string)($r['options_json']??'[]'),true);
        $correct=json_decode((string)($r['correct_json']??'[]'),true);
        return new Question((int)$r['id_shop'],(int)$r['course_id'],(int)$r['category_id'],(string)$r['type'],(string)$r['title'],(string)$r['question_text'],is_array($options)?$options:[],is_array($correct)?$correct:[],(float)$r['default_mark'],(string)($r['feedback']??''),(int)$r['id_pslms_qbank_question']);
    }
    private function hydrateQuiz(array $r): Quiz { return new Quiz((int)$r['id_shop'],(int)$r['course_id'],(int)$r['section_id'],(string)$r['title'],(string)($r['intro']??''),(int)$r['time_limit_minutes'],(int)$r['max_attempts'],(float)$r['pass_percent'],(string)$r['grade_method'],(bool)$r['shuffle_questions'],(bool)$r['visible'],(int)$r['id_pslms_quiz']); }
    private function hydrateAttempt(array $r): Attempt {
        $order=json_decode((string)($r['question_order_json']??'[]'),true);
        return new Attempt((int)$r['id_shop'],(int)$r['quiz_id'],(int)$r['course_id'],(int)$r['customer_id'],(int)$r['attempt_number'],(string)$r['status'],!empty($r['started_at'])?new \DateTimeImmutable((string)$r['started_at']):null,!empty($r['submitted_at'])?new \DateTimeImmutable((string)$r['submitted_at']):null,(float)$r['grade'],(float)$r['max_grade'],(float)$r['percent'],is_array($order)?array_map('intval',$order):[],(int)$r['id_pslms_quiz_attempt']);
    }
}
