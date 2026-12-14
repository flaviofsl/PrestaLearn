<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix = 'Pslms\\Identity\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Identity\Infrastructure\Install\IdentityInstaller;
class Pslms_Identity extends Module
{
    public function __construct()
    {
        $this->name = 'pslms_identity';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'TeuSoftware';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '9.2.0', 'max' => '9.2.99'];
        parent::__construct();
        $this->displayName = $this->trans('PSLMS Identity', [], 'Modules.Pslmsidentity.Admin');
        $this->description = $this->trans('Learning profile, course roles and external identity links.', [], 'Modules.Pslmsidentity.Admin');
    }
    public function install(): bool
    {
        if (!Module::isInstalled('pslms_core') || !Module::isEnabled('pslms_core')) {
            $this->_errors[] = $this->trans('Install and enable PSLMS Core first.', [], 'Modules.Pslmsidentity.Admin');
            return false;
        }
        return parent::install()
            && $this->registerHook('moduleRoutes')
            && (new IdentityInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool
    {
        // Nao apaga perfil nem papel na desinstalacao.
        return parent::uninstall();
    }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_identity_profile' => [
                'controller' => 'profile',
                'rule' => 'meus-cursos/perfil',
                'keywords' => [],
                'params' => ['fc' => 'module', 'module' => 'pslms_identity'],
            ],
        ];
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
