<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Grade\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Grade\Infrastructure\Install\GradeInstaller;
class Pslms_Grade extends Module
{
    public function __construct()
    {
        $this->name='pslms_grade'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Gradebook',[],'Modules.Pslmsgrade.Admin');
        $this->description=$this->trans('Grade categories, items, aggregation, student report and activity grade sync.',[],'Modules.Pslmsgrade.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity','pslms_course'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmsgrade.Admin');
                return false;
            }
        }
        return parent::install() && $this->registerHook('moduleRoutes') && (new GradeInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return ['pslms_grade_report'=>['controller'=>'report','rule'=>'meus-cursos/{slug}/notas','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug']],'params'=>['fc'=>'module','module'=>'pslms_grade']]];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
