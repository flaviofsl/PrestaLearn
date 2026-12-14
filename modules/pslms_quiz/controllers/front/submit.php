<?php
declare(strict_types=1);
use Pslms\Quiz\Domain\QuestionGrader;
use Pslms\Quiz\Domain\QuizService;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineQuizRepository;
class Pslms_QuizSubmitModuleFrontController extends ModuleFrontController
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
        if ($quiz!==null && $access->denyReason($shopId,$quiz->courseId,$customerId)===null) {
            $attempt=$repository->openAttempt($shopId,$quizId,$customerId);
            if ($attempt!==null) {
                $answers=[];
                foreach ($repository->quizQuestions($shopId,$quizId) as $row) {
                    $question=$row['question']; $qid=$question->id??0;
                    $answers[$qid]=match($question->type) {
                        'multichoice'=>['choices'=>array_map('intval',(array)Tools::getValue('q'.$qid.'_choices',[]))],
                        'truefalse'=>['value'=>Tools::getValue('q'.$qid.'_value')==='1'],
                        'shortanswer','essay'=>['text'=>(string)Tools::getValue('q'.$qid.'_text')],
                        'numerical'=>['value'=>Tools::getValue('q'.$qid.'_value')],
                        'matching','randomsamatch'=>['pairs'=>(array)Tools::getValue('q'.$qid.'_pairs',[])],
                        'calculated','calculatedsimple'=>['value'=>Tools::getValue('q'.$qid.'_value')],
                        'calculatedmulti'=>['choices'=>array_map('intval',(array)Tools::getValue('q'.$qid.'_choices',[]))],
                        'ddimageortext','ddmarker','ddwtos','gapselect'=>['placements'=>json_decode((string)Tools::getValue('q'.$qid.'_placements','{}'),true)?:[]],
                        'multianswer'=>['subanswers'=>(array)Tools::getValue('q'.$qid.'_subanswers',[])],
                        'ordering'=>['order'=>(array)Tools::getValue('q'.$qid.'_order',[])],
                        'description'=>[],
                        default=>[],
                    };
                }
                try {
                    (new QuizService($repository,new QuestionGrader(),new DoctrineAuditLogger($connection)))->submit($quiz,$attempt,$answers);
                } catch (Throwable $e) { $this->errors[]=$e->getMessage(); }
            }
        }
        Tools::redirect($this->context->link->getModuleLink('pslms_quiz','view',['slug'=>$slug,'id'=>$quizId]));
    }
}
