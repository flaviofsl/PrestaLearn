<?php
declare(strict_types=1);
use Pslms\Activities\Domain\ActivityService;
use Pslms\Activities\Domain\ActivityTypeRegistry;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineActivityRepository;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineAuditLogger;
class Pslms_ActivitiesListModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $slug=(string)Tools::getValue('slug');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineActivityRepository($connection);
        $courseId=$repository->courseIdBySlug($shopId,$slug);
        if ($courseId===null) { $this->errors[]='Course not found.'; $this->setTemplate('module:pslms_activities/views/templates/front/denied.tpl'); return; }
        $access=new DoctrineAccessChecker($connection);
        $denyReason=$access->denyReason($shopId,$courseId,$customerId);
        if ($denyReason!==null) {
            $this->context->smarty->assign(['pslmsDenyReason'=>$denyReason]);
            $this->setTemplate('module:pslms_activities/views/templates/front/denied.tpl');
            return;
        }
        $canReview=$access->canReview($shopId,$courseId,$customerId);
        $activities=$repository->listForCourse($shopId,$courseId,!$canReview);
        $completions=$repository->completionsForCustomer($shopId,$courseId,$customerId);
        $service=new ActivityService($repository,new ActivityTypeRegistry(),new DoctrineAuditLogger($connection));
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,
            'pslmsSections'=>$repository->sectionsForCourse($shopId,$courseId),
            'pslmsActivities'=>$activities,
            'pslmsCompletions'=>$completions,
            'pslmsProgressPercent'=>$service->progressPercent($shopId,$courseId,$customerId),
        ]);
        $this->setTemplate('module:pslms_activities/views/templates/front/list.tpl');
    }
}
