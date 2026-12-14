<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix='Pslms\\MoodleCompat\\';
    if (!str_starts_with($class,$prefix)) { return; }
    $file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\MoodleCompat\Infrastructure\Install\MoodleCompatInstaller;
class Pslms_Moodle_Compat extends Module
{
    public function __construct()
    {
        $this->name='pslms_moodle_compat'; $this->tab='administration'; $this->version='1.0.0';
        $this->author='TeuSoftware'; $this->need_instance=0; $this->bootstrap=true;
        $this->ps_versions_compliancy=['min'=>'9.2.0','max'=>'9.2.99'];
        parent::__construct();
        $this->displayName=$this->trans('PSLMS Moodle Compatibility', [], 'Modules.Pslmsmoodlecompat.Admin');
        $this->description=$this->trans('Creates the 501 Moodle 5.3 mdl_ tables as-is for compatibility with old installations.', [], 'Modules.Pslmsmoodlecompat.Admin');
    }
    public function install(): bool
    {
        return parent::install() && (new MoodleCompatInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
