<?php
declare(strict_types=1);
use Pslms\Enrolment\Application\SelfEnrolHandler;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineAuditLogger;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineCohortRepository;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineCourseCatalog;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineEnrolmentRepository;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineEventRecorder;
class Pslms_EnrolmentSelfenrolModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        if (Tools::isSubmit('submitPslmsSelfEnrol')) {
            $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
            $handler=new SelfEnrolHandler(
                new DoctrineCourseCatalog($connection),
                new DoctrineCohortRepository($connection),
                new EnrolmentService(new DoctrineEnrolmentRepository($connection),new DoctrineAuditLogger($connection),new DoctrineEventRecorder($connection))
            );
            try {
                $handler((int)$this->context->shop->id,(int)Tools::getValue('course_id'),(int)$this->context->customer->id,(string)Tools::getValue('enrolment_key'));
                Tools::redirect($this->context->link->getModuleLink('pslms_enrolment','mycourses'));
            } catch (Throwable $e) {
                $this->errors[]=$e->getMessage();
            }
        }
        $this->setTemplate('module:pslms_enrolment/views/templates/front/self-enrol.tpl');
    }
}
