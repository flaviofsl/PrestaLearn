<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
use Pslms\Quiz\Domain\Port\AuditLoggerInterface;
use Pslms\Quiz\Domain\Port\QuizRepositoryInterface;
final class QuizService {
    public function __construct(
        private readonly QuizRepositoryInterface $repository,
        private readonly QuestionGrader $grader,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function startOrResume(Quiz $quiz,int $customerId): Attempt {
        if ($quiz->id===null) { throw new \DomainException('Quiz id is required.'); }
        $open=$this->repository->openAttempt($quiz->shopId,$quiz->id,$customerId);
        if ($open!==null) { return $open; }
        $attempts=$this->repository->attempts($quiz->shopId,$quiz->id,$customerId);
        if ($quiz->maxAttempts>0 && count($attempts)>=$quiz->maxAttempts) { throw new \DomainException('Maximum attempts reached.'); }
        $questions=$this->repository->quizQuestions($quiz->shopId,$quiz->id);
        if ($questions===[]) { throw new \DomainException('Quiz has no questions.'); }
        $order=array_map(fn(array $row):int=>$row['question']->id??0,$questions);
        if ($quiz->shuffleQuestions) { shuffle($order); }
        $attempt=new Attempt($quiz->shopId,$quiz->id,$quiz->courseId,$customerId,count($attempts)+1,'in_progress',new \DateTimeImmutable('now'),null,0.0,0.0,0.0,$order);
        $id=$this->repository->saveAttempt($attempt);
        $this->audit->log($quiz->shopId,'customer',$customerId,'quiz.attempt_started','quiz_attempt',$id,['quiz_id'=>$quiz->id]);
        return new Attempt($attempt->shopId,$attempt->quizId,$attempt->courseId,$attempt->customerId,$attempt->attemptNumber,$attempt->status,$attempt->startedAt,null,0.0,0.0,0.0,$order,$id);
    }
    /** @param array<int,array<string,mixed>> $answersByQuestionId */
    public function submit(Quiz $quiz,Attempt $attempt,array $answersByQuestionId,?\DateTimeImmutable $now=null): Attempt {
        if ($quiz->id===null||$attempt->id===null) { throw new \DomainException('Quiz and attempt ids are required.'); }
        if ($attempt->status!=='in_progress') { throw new \DomainException('Attempt already submitted.'); }
        $now ??= new \DateTimeImmutable('now');
        $late=$quiz->timeLimitMinutes>0 && $attempt->startedAt!==null && $now>$attempt->startedAt->modify('+'.$quiz->timeLimitMinutes.' minutes');
        $grade=0.0; $maxGrade=0.0; $pendingManual=false;
        foreach ($this->repository->quizQuestions($quiz->shopId,$quiz->id) as $row) {
            $question=$row['question']; $mark=$row['mark']; $maxGrade+=$mark;
            $answerData=$answersByQuestionId[$question->id??0]??[];
            $rawAwarded=$this->grader->grade($question,is_array($answerData)?$answerData:[],$mark);
            $behaviour=(new BehaviourCalculator())->apply($quiz->behaviour,$rawAwarded,$mark,is_array($answerData)?$answerData:[]);
            $awarded=$rawAwarded===null?null:$behaviour['mark'];
            if ($awarded===null) {
                $pendingManual=true;
                $this->repository->saveAnswer(new Answer($quiz->shopId,$attempt->id,$question->id??0,is_array($answerData)?$answerData:[],0.0,false,$late?'Late submission.':''));
            } else {
                $grade+=$awarded;
                $this->repository->saveAnswer(new Answer($quiz->shopId,$attempt->id,$question->id??0,is_array($answerData)?$answerData:[],$awarded,true,($late?'Late submission. ':'').$question->feedback));
            }
        }
        $attempt->grade=round($grade,4);
        $attempt->maxGrade=$maxGrade;
        $attempt->percent=$maxGrade>0?round(($grade/$maxGrade)*100,4):0.0;
        $attempt->submittedAt=$now;
        $attempt->status=$pendingManual?'submitted':'graded';
        $this->repository->saveAttempt($attempt);
        $this->audit->log($quiz->shopId,'customer',$attempt->customerId,'quiz.attempt_submitted','quiz_attempt',$attempt->id,['quiz_id'=>$quiz->id,'percent'=>$attempt->percent,'late'=>$late]);
        return $attempt;
    }
    public function gradeEssay(Quiz $quiz,Attempt $attempt,int $questionId,float $markAwarded,string $feedback,?int $actorId): Attempt {
        if ($attempt->id===null) { throw new \DomainException('Attempt id is required.'); }
        $this->repository->gradeEssayAnswer($quiz->shopId,$attempt->id,$questionId,$markAwarded,trim($feedback));
        $answers=$this->repository->answers($quiz->shopId,$attempt->id);
        $grade=0.0; $pending=false;
        foreach ($answers as $answer) {
            if (!$answer->graded) { $pending=true; continue; }
            $grade+=$answer->markAwarded;
        }
        $attempt->grade=round($grade,4);
        $attempt->percent=$attempt->maxGrade>0?round(($grade/$attempt->maxGrade)*100,4):0.0;
        $attempt->status=$pending?'submitted':'graded';
        $this->repository->saveAttempt($attempt);
        $this->audit->log($quiz->shopId,'employee',$actorId,'quiz.essay_graded','quiz_attempt',$attempt->id,['question_id'=>$questionId,'mark'=>$markAwarded]);
        return $attempt;
    }
}
