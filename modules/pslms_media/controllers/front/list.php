<?php
declare(strict_types=1);
use Pslms\Media\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Media\Infrastructure\Doctrine\DoctrineMediaRepository;
class Pslms_MediaListModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $slug=(string)Tools::getValue('slug');
        $repository=new DoctrineMediaRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        $courseId=$repository->courseIdBySlug($shopId,$slug);
        $access=new DoctrineAccessChecker($this->getContainer()->get('doctrine.dbal.default_connection'));
        if ($courseId===null || $access->denyReason($shopId,$courseId,$customerId)!==null) {
            $this->context->smarty->assign(['pslmsDenyReason'=>'media_access_denied']);
            $this->setTemplate('module:pslms_media/views/templates/front/denied.tpl'); return;
        }
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,
            'pslmsMediaItems'=>$repository->items($shopId,$courseId,!$access->canReview($shopId,$courseId,$customerId)),
            'pslmsMediaProgress'=>$repository->progressForCustomer($shopId,$courseId,$customerId),
        ]);
        $this->setTemplate('module:pslms_media/views/templates/front/list.tpl');
    }
}
