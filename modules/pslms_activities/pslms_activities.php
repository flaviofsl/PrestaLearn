<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Activities\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Activities\Infrastructure\Install\ActivitiesInstaller;
class Pslms_Activities extends Module
{
    public function __construct()
    {
        $this->name='pslms_activities'; $this->tab='administration'; $this->version='1.3.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Activities',[],'Modules.Pslmsactivities.Admin');
        $this->description=$this->trans('Course activities: label, page, resource, url, folder, book, lesson and subsection.',[],'Modules.Pslmsactivities.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity','pslms_course','pslms_enrolment'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmsactivities.Admin');
                return false;
            }
        }
        return parent::install() && $this->registerHook('moduleRoutes') && (new ActivitiesInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_activities_list'=>['controller'=>'list','rule'=>'meus-cursos/{slug}/atividades','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug']],'params'=>['fc'=>'module','module'=>'pslms_activities']],
            'pslms_activities_view'=>['controller'=>'view','rule'=>'meus-cursos/{slug}/atividade/{id}','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug'],'id'=>['regexp'=>'[0-9]+','param'=>'id']],'params'=>['fc'=>'module','module'=>'pslms_activities']],
            'pslms_activities_complete'=>['controller'=>'complete','rule'=>'meus-cursos/{slug}/atividade/{id}/concluir','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug'],'id'=>['regexp'=>'[0-9]+','param'=>'id']],'params'=>['fc'=>'module','module'=>'pslms_activities']],
            'pslms_activities_respond'=>['controller'=>'respond','rule'=>'meus-cursos/{slug}/atividade/{id}/responder','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug'],'id'=>['regexp'=>'[0-9]+','param'=>'id']],'params'=>['fc'=>'module','module'=>'pslms_activities']],
        ];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
