<?php
declare(strict_types=1);
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineCourseCatalog;
use Pslms\Enrolment\Infrastructure\Doctrine\DoctrineEnrolmentRepository;
class Pslms_EnrolmentMycoursesModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id;
        $customerId=(int)$this->context->customer->id;
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineEnrolmentRepository($connection);
        $catalog=new DoctrineCourseCatalog($connection);
        $items=[];
        foreach ($repository->listForCustomer($shopId,$customerId) as $enrolment) {
            $course=$catalog->course($shopId,$enrolment->courseId);
            $items[]=['enrolment'=>$enrolment,'course'=>$course,'denyReason'=>$enrolment->denyReasonAt(new DateTimeImmutable('now'))];
        }
        $this->context->smarty->assign(['pslmsEnrolments'=>$items]);
        $this->setTemplate('module:pslms_enrolment/views/templates/front/my-courses.tpl');
    }
}
