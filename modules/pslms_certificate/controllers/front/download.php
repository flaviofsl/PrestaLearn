<?php
declare(strict_types=1);
use Pslms\Certificate\Domain\CertificatePdfGenerator;
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineCertificateRepository;
class Pslms_CertificateDownloadModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $repository=new DoctrineCertificateRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        $certificate=$repository->findCertificate($shopId,(int)Tools::getValue('id'));
        if ($certificate===null||($certificate->customerId!==$customerId&&!$repository->canReview($shopId,$certificate->courseId,$customerId))) {
            header('HTTP/1.1 403 Forbidden'); echo 'Access denied.'; exit;
        }
        $url=$this->context->link->getBaseLink().'certificado/'.$certificate->publicCode;
        $pdf=(new CertificatePdfGenerator())->generate($certificate,$url);
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="certificate-'.$certificate->publicCode.'.pdf"');
        header('Content-Length: '.strlen($pdf));
        echo $pdf;
        exit;
    }
}
