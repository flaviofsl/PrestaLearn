<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Repository\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Repository\Infrastructure\Install\RepositoryInstaller;
class Pslms_Repository extends Module
{
    public function __construct()
    {
        $this->name='pslms_repository'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Repository',[],'Modules.Pslmsrepository.Admin');
        $this->description=$this->trans('Protected course files, assign uploads and SCORM/H5P packages.',[],'Modules.Pslmsrepository.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity','pslms_course'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmsrepository.Admin');
                return false;
            }
        }
        return parent::install() && $this->registerHook('moduleRoutes') && (new RepositoryInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_repository_download'=>['controller'=>'download','rule'=>'meus-cursos/arquivo/{id}','keywords'=>['id'=>['regexp'=>'[0-9]+','param'=>'id']],'params'=>['fc'=>'module','module'=>'pslms_repository']],
            'pslms_repository_package'=>['controller'=>'package','rule'=>'meus-cursos/pacote/{id}/{path}','keywords'=>['id'=>['regexp'=>'[0-9]+','param'=>'id'],'path'=>['regexp'=>'.+','param'=>'path']],'params'=>['fc'=>'module','module'=>'pslms_repository']],
        ];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
