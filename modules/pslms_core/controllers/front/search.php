<?php
declare(strict_types=1);
use Pslms\Core\Domain\StudentSearchService;
class Pslms_CoreSearchModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $query=(string)Tools::getValue('q');
        $service=new StudentSearchService($this->getContainer()->get('doctrine.dbal.default_connection'));
        $this->context->smarty->assign([
            'pslmsQuery'=>$query,
            'pslmsResults'=>$service->search((int)$this->context->shop->id,(int)$this->context->customer->id,$query),
        ]);
        $this->setTemplate('module:pslms_core/views/templates/front/search.tpl');
    }
}
