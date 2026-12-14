<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Course\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Course\Infrastructure\Doctrine\DoctrineCourseRepository;
use Pslms\Course\Infrastructure\Doctrine\DoctrineEnrolmentChecker;
use Pslms\Course\Infrastructure\Install\CourseInstaller;
class Pslms_Course extends Module
{
    public function __construct()
    {
        $this->name='pslms_course'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Course',[],'Modules.Pslmscourse.Admin');
        $this->description=$this->trans('Courses, sections, formats and product links.',[],'Modules.Pslmscourse.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmscourse.Admin');
                return false;
            }
        }
        return parent::install()
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('moduleRoutes')
            && (new CourseInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return ['pslms_course_page'=>[
            'controller'=>'course','rule'=>'meus-cursos/{slug}',
            'keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug']],
            'params'=>['fc'=>'module','module'=>'pslms_course'],
        ]];
    }
    /** Widget fino no produto. Sem curso vinculado, nao mostra nada. */
    public function hookDisplayProductAdditionalInfo(array $params): string
    {
        $product=$params['product']??null;
        $productId=is_array($product)?(int)($product['id_product']??$product['id']??0):(int)($product->id??0);
        if ($productId<=0) { return ''; }
        $shopId=(int)$this->context->shop->id;
        $connection=$this->getContainer()->get('doctrine.dbal.default_connection');
        $repository=new DoctrineCourseRepository($connection);
        $courses=$repository->coursesByProduct($shopId,$productId,0);
        if ($courses===[]) { return ''; }
        $customerId=$this->context->customer && $this->context->customer->isLogged() ? (int)$this->context->customer->id : 0;
        $checker=new DoctrineEnrolmentChecker($connection);
        $items=[];
        foreach ($courses as $course) {
            $items[]=['course'=>$course,'enrolled'=>$customerId>0 && $checker->hasActiveEnrolment($shopId,$course->id??0,$customerId)];
        }
        $this->context->smarty->assign(['pslmsProductCourses'=>$items]);
        return $this->fetch('module:pslms_course/views/templates/hook/product-course.tpl');
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
