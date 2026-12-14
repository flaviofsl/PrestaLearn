<?php
declare(strict_types=1);
use Pslms\Grade\Domain\AggregationCalculator;
use Pslms\Grade\Domain\GradebookService;
use Pslms\Grade\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Grade\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Grade\Infrastructure\Doctrine\DoctrineGradeRepository;
class Pslms_GradeReportModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $slug=(string)Tools::getValue('slug');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineGradeRepository($connection);
        $courseId=$repository->courseIdBySlug($shopId,$slug);
        $access=new DoctrineAccessChecker($connection);
        if ($courseId===null || $access->denyReason($shopId,$courseId,$customerId)!==null) {
            $this->context->smarty->assign(['pslmsDenyReason'=>$courseId===null?'course_not_found':$access->denyReason($shopId,$courseId,$customerId)]);
            $this->setTemplate('module:pslms_grade/views/templates/front/denied.tpl');
            return;
        }
        $service=new GradebookService($repository,new AggregationCalculator(),new DoctrineAuditLogger($connection));
        $report=$service->studentReport($shopId,$courseId,$customerId,!$access->canReview($shopId,$courseId,$customerId));
        $this->context->smarty->assign(['pslmsCourseSlug'=>$slug,'pslmsGradeReport'=>$report]);
        $this->setTemplate('module:pslms_grade/views/templates/front/report.tpl');
    }
}
