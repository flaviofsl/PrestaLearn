<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\Certificate\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Certificate\Infrastructure\Install\CertificateInstaller;
class Pslms_Certificate extends Module
{
    public function __construct()
    {
        $this->name='pslms_certificate'; $this->tab='administration'; $this->version='1.0.0'; $this->author='TeuSoftware';
        $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Certificate',[],'Modules.Pslmscertificate.Admin');
        $this->description=$this->trans('Course completion rules, certificates and public verification.',[],'Modules.Pslmscertificate.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core','pslms_identity','pslms_course','pslms_enrolment'] as $dependency) {
            if (!Module::isInstalled($dependency)||!Module::isEnabled($dependency)) {
                $this->_errors[]=$this->trans('Install and enable %module% first.',['%module%'=>$dependency],'Modules.Pslmscertificate.Admin');
                return false;
            }
        }
        return parent::install() && $this->registerHook('moduleRoutes') && (new CertificateInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_certificate_mine'=>['controller'=>'mine','rule'=>'meus-cursos/certificados','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_certificate']],
            'pslms_certificate_course_status'=>['controller'=>'status','rule'=>'meus-cursos/{slug}/conclusao','keywords'=>['slug'=>['regexp'=>'[a-z0-9-]+','param'=>'slug']],'params'=>['fc'=>'module','module'=>'pslms_certificate']],
            'pslms_certificate_download'=>['controller'=>'download','rule'=>'meus-cursos/certificados/{id}/pdf','keywords'=>['id'=>['regexp'=>'[0-9]+','param'=>'id']],'params'=>['fc'=>'module','module'=>'pslms_certificate']],
            'pslms_certificate_verify'=>['controller'=>'verify','rule'=>'certificado/{code}','keywords'=>['code'=>['regexp'=>'[A-Za-z0-9-]+','param'=>'code']],'params'=>['fc'=>'module','module'=>'pslms_certificate']],
        ];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
