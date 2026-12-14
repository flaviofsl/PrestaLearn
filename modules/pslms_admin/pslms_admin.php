<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Admin\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
class Pslms_Admin extends Module
{
    public function __construct()
    {
        $this->name='pslms_admin'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Admin',[],'Modules.Pslmsadmin.Admin');
        $this->description=$this->trans('LMS dashboard, global search, reports, tasks and health.',[],'Modules.Pslmsadmin.Admin');
    }
    public function install(): bool
    {
        if (!Module::isInstalled('pslms_core')||!Module::isEnabled('pslms_core')) {
            $this->_errors[]=$this->trans('Install and enable pslms_core first.',[],'Modules.Pslmsadmin.Admin');
            return false;
        }
        return parent::install() && $this->installTab();
    }
    public function uninstall(): bool { return $this->uninstallTab() && parent::uninstall(); }
    private function installTab(): bool
    {
        if (Tab::getIdFromClassName('AdminPslmsDashboard')) { return true; }
        $tab=new Tab();
        $tab->class_name='AdminPslmsDashboard';
        $tab->module=$this->name;
        $tab->id_parent=Tab::getIdFromClassName('AdminParentModulesSf') ?: 0;
        foreach (Language::getLanguages(false) as $language) {
            $tab->name[(int)$language['id_lang']]='PSLMS';
        }
        return (bool)$tab->add();
    }
    private function uninstallTab(): bool
    {
        $id=Tab::getIdFromClassName('AdminPslmsDashboard');
        if (!$id) { return true; }
        $tab=new Tab((int)$id);
        return (bool)$tab->delete();
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
