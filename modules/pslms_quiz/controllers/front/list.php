<?php
declare(strict_types=1);
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Quiz\Infrastructure\Doctrine\DoctrineQuizRepository;
class Pslms_QuizListModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $slug=(string)Tools::getValue('slug');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineQuizRepository($connection);
        $courseId=$repository->courseIdBySlug($shopId,$slug);
        $access=new DoctrineAccessChecker($connection);
        if ($courseId===null || $access->denyReason($shopId,$courseId,$customerId)!==null) {
            $this->context->smarty->assign(['pslmsDenyReason'=>$courseId===null?'course_not_found':$access->denyReason($shopId,$courseId,$customerId)]);
            $this->setTemplate('module:pslms_quiz/views/templates/front/denied.tpl'); return;
        }
        $this->context->smarty->assign(['pslmsCourseSlug'=>$slug,'pslmsQuizzes'=>$repository->quizzes($shopId,$courseId,!$access->canReview($shopId,$courseId,$customerId))]);
        $this->setTemplate('module:pslms_quiz/views/templates/front/list.tpl');
    }
}
