<?php
declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'Pslms\\Core\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    $file = __DIR__ . '/src/' . $relative;
    if (is_file($file)) {
        require_once $file;
    }
});

use Pslms\Core\Infrastructure\Install\CoreInstaller;

class Pslms_Core extends Module
{
    public function __construct()
    {
        $this->name = 'pslms_core';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'TeuSoftware';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '9.2.0', 'max' => '9.2.99'];

        parent::__construct();

        $this->displayName = $this->trans('PSLMS Core', [], 'Modules.Pslmscore.Admin');
        $this->description = $this->trans('Shared LMS kernel: availability, custom fields, audit and events.', [], 'Modules.Pslmscore.Admin');
    }

    public function install(): bool
    {
        return parent::install() && $this->registerHook('moduleRoutes') && (new CoreInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }

    public function uninstall(): bool
    {
        // Nao apaga tabela com dado na desinstalacao. Remocao definitiva e operacao manual auditada.
        return parent::uninstall();
    }

    public function hookModuleRoutes(): array
    {
        return ['pslms_core_search'=>['controller'=>'search','rule'=>'meus-cursos/busca','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_core']]];
    }

    public function isUsingNewTranslationSystem(): bool
    {
        return true;
    }
}
