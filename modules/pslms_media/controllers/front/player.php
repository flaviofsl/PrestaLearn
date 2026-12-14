<?php
declare(strict_types=1);
use Pslms\Media\Domain\EmbedUrlBuilder;
use Pslms\Media\Infrastructure\Doctrine\DoctrineAccessChecker;
use Pslms\Media\Infrastructure\Doctrine\DoctrineMediaRepository;
class Pslms_MediaPlayerModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug'); $mediaId=(int)Tools::getValue('id');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineMediaRepository($connection);
        $item=$repository->findItem($shopId,$mediaId);
        $access=new DoctrineAccessChecker($connection);
        if ($item===null || $repository->courseIdBySlug($shopId,$slug)!==$item->courseId || $access->denyReason($shopId,$item->courseId,$customerId)!==null || (!$item->visible && !$access->canReview($shopId,$item->courseId,$customerId))) {
            $this->context->smarty->assign(['pslmsDenyReason'=>'media_access_denied']);
            $this->setTemplate('module:pslms_media/views/templates/front/denied.tpl'); return;
        }
        $sourceUrl=$item->sourceType==='file'
            ? $this->context->link->getBaseLink().'meus-cursos/arquivo/'.$item->fileId
            : $item->sourceUrl;
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,'pslmsMedia'=>$item,
            'pslmsMediaSourceUrl'=>$sourceUrl,
            'pslmsMediaEmbedUrl'=>(new EmbedUrlBuilder())->embedUrl($item),
            'pslmsMediaCaptions'=>$repository->captions($shopId,$mediaId),
            'pslmsMediaProgress'=>$repository->findProgress($shopId,$mediaId,$customerId),
        ]);
        $this->setTemplate('module:pslms_media/views/templates/front/player.tpl');
    }
}
