<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Communication\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Communication\Infrastructure\Install\CommunicationInstaller;
class Pslms_Communication extends Module
{
    public function __construct()
    {
        $this->name='pslms_communication'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Communication',[],'Modules.Pslmscommunication.Admin');
        $this->description=$this->trans('Notification queue, templates, internal messages and WhatsApp bridge.',[],'Modules.Pslmscommunication.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity','pslms_course'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmscommunication.Admin');
                return false;
            }
        }
        return parent::install() && $this->registerHook('moduleRoutes') && (new CommunicationInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_communication_inbox'=>['controller'=>'inbox','rule'=>'meus-cursos/mensagens','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_communication']],
            'pslms_communication_preferences'=>['controller'=>'preferences','rule'=>'meus-cursos/mensagens/preferencias','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_communication']],
        ];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
