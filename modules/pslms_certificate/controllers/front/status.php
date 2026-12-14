<?php
declare(strict_types=1);
use Pslms\Certificate\Domain\CertificateService;
use Pslms\Certificate\Domain\CompletionEvaluator;
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineCertificateRepository;
use Pslms\Certificate\Infrastructure\Doctrine\DoctrineEventRecorder;
class Pslms_CertificateStatusModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id; $slug=(string)Tools::getValue('slug');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineCertificateRepository($connection);
        $courseId=$repository->courseIdBySlug($shopId,$slug);
        if ($courseId===null) {
            $this->context->smarty->assign(['pslmsDenyReason'=>'course_not_found']);
            $this->setTemplate('module:pslms_certificate/views/templates/front/denied.tpl'); return;
        }
        $service=new CertificateService($repository,new CompletionEvaluator(),new DoctrineAuditLogger($connection),new DoctrineEventRecorder($connection));
        $result=$service->recalculate($shopId,$courseId,$customerId,'student_view');
        $this->context->smarty->assign([
            'pslmsCourseSlug'=>$slug,
            'pslmsCompletion'=>$result['evaluation'],
            'pslmsCertificate'=>$result['certificate'],
        ]);
        $this->setTemplate('module:pslms_certificate/views/templates/front/status.tpl');
    }
}
