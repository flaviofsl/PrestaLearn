<?php
declare(strict_types=1);
use Pslms\Activities\Domain\CompletionService;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Activities\Infrastructure\Doctrine\DoctrineActivityRepository;
class Pslms_ActivitiesCompleteModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug'); $activityId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineActivityRepository($connection);
        $activity=$repository->find($shopId,$activityId);
        $access=new DoctrineAccessChecker($connection);
        if ($activity!==null && $access->denyReason($shopId,$activity->courseId,$customerId)===null) {
            (new CompletionService($repository))->complete($activity,$customerId);
        }
        Tools::redirect($this->context->link->getModuleLink('pslms_activities','list',['slug'=>$slug]));
    }
}
