<?php
declare(strict_types=1);
use Pslms\Course\Infrastructure\Doctrine\DoctrineCourseRepository;
use Pslms\Course\Infrastructure\Doctrine\DoctrineEnrolmentChecker;
class Pslms_CourseCourseModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id;
        $customerId=(int)$this->context->customer->id;
        $slug=(string)Tools::getValue('slug');
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineCourseRepository($connection);
        $course=$repository->findBySlug($shopId,$slug);
        if ($course===null || $course->id===null) {
            $this->errors[]=$this->trans('Course not found.',[],'Modules.Pslmscourse.Shop');
            $this->setTemplate('module:pslms_course/views/templates/front/course-denied.tpl');
            return;
        }
        $checker=new DoctrineEnrolmentChecker($connection);
        $denyReason=$checker->denyReason($shopId,$course->id,$customerId);
        $this->context->smarty->assign([
            'pslmsCourse'=>$course,
            'pslmsSections'=>$denyReason===null?$repository->sections($shopId,$course->id):[],
            'pslmsDenyReason'=>$denyReason,
        ]);
        $this->setTemplate($denyReason===null?'module:pslms_course/views/templates/front/course.tpl':'module:pslms_course/views/templates/front/course-denied.tpl');
    }
}
