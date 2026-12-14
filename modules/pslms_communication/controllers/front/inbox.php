<?php
declare(strict_types=1);
use Pslms\Communication\Infrastructure\Doctrine\DoctrineCommunicationRepository;
class Pslms_CommunicationInboxModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $repository=new DoctrineCommunicationRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        $readId=(int)Tools::getValue('read');
        if ($readId>0) { $repository->markInternalRead($shopId,$customerId,$readId); }
        $this->context->smarty->assign(['pslmsMessages'=>$repository->internalMessages($shopId,$customerId)]);
        $this->setTemplate('module:pslms_communication/views/templates/front/inbox.tpl');
    }
}
