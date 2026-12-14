<?php
declare(strict_types=1);
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineCertificateRepository;
class Pslms_CertificateMineModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $repository=new DoctrineCertificateRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        $this->context->smarty->assign(['pslmsCertificates'=>$repository->certificatesForStudent((int)$this->context->shop->id,(int)$this->context->customer->id)]);
        $this->setTemplate('module:pslms_certificate/views/templates/front/mine.tpl');
    }
}
