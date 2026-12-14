<?php
declare(strict_types=1);
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineCertificateRepository;
class Pslms_CertificateVerifyModuleFrontController extends ModuleFrontController
{
    public $auth = false;
    public function initContent(): void
    {
        parent::initContent();
        $repository=new DoctrineCertificateRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        $certificate=$repository->findByCode((string)Tools::getValue('code'));
        $this->context->smarty->assign(['pslmsCertificate'=>$certificate]);
        $this->setTemplate('module:pslms_certificate/views/templates/front/verify.tpl');
    }
}
