<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Ai\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
class Pslms_Ai extends Module
{
    public function __construct()
    {
        $this->name='pslms_ai'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS AI',[],'Modules.Pslmsai.Admin');
        $this->description=$this->trans('Course assistant and editor AI with pluggable providers.',[],'Modules.Pslmsai.Admin');
    }
    public function install(): bool
    {
        if (!Module::isInstalled('pslms_core')||!Module::isEnabled('pslms_core')) {
            $this->_errors[]=$this->trans('Install and enable pslms_core first.',[],'Modules.Pslmsai.Admin');
            return false;
        }
        return parent::install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
