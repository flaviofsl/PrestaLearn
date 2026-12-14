<?php
declare(strict_types=1);
use Pslms\Quiz\Domain\QuestionGrader;
use Pslms\Quiz\Domain\QuizService;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineQuizRepository;
class Pslms_QuizViewModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug'); $quizId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineQuizRepository($connection);
        $quiz=$repository->findQuiz($shopId,$quizId);
        $access=new DoctrineAccessChecker($connection);
        if ($quiz===null || $repository->courseIdBySlug($shopId,$slug)!==$quiz->courseId || $access->denyReason($shopId,$quiz->courseId,$customerId)!==null || (!$quiz->visible && !$access->canReview($shopId,$quiz->courseId,$customerId))) {
            $this->context->smarty->assign(['pslmsDenyReason'=>'quiz_access_denied']);
            $this->setTemplate('module:pslms_quiz/views/templates/front/denied.tpl'); return;
        }
        $service=new QuizService($repository,new QuestionGrader(),new DoctrineAuditLogger($connection));
        try { $attempt=$service->startOrResume($quiz,$customerId); }
        catch (Throwable $e) {
            $attempts=$repository->attempts($shopId,$quizId,$customerId);
            $attempt=$attempts===[]?null:$attempts[count($attempts)-1];
            $this->context->smarty->assign(['pslmsQuizError'=>$e->getMessage()]);
        }
        $questions=$repository->quizQuestions($shopId,$quizId);
        if ($attempt!==null && $attempt->questionOrder!==[]) {
            $byId=[]; foreach($questions as $row){$byId[$row['question']->id]=$row;}
            $ordered=[]; foreach($attempt->questionOrder as $qid){if(isset($byId[$qid])){$ordered[]=$byId[$qid];}}
            if ($ordered!==[]) { $questions=$ordered; }
        }
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,'pslmsQuiz'=>$quiz,'pslmsAttempt'=>$attempt,
            'pslmsQuizQuestions'=>$questions,
            'pslmsAnswers'=>($attempt!==null&&$attempt->id!==null)?$repository->answers($shopId,$attempt->id):[],
            'pslmsAttempts'=>$repository->attempts($shopId,$quizId,$customerId),
        ]);
        $this->setTemplate('module:pslms_quiz/views/templates/front/view.tpl');
    }
}
