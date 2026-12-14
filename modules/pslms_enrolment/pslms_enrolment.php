<?php
declare(strict_types=1);
if (!defined('_PS_VERSION_')) { exit; }
spl_autoload_register(static function (string $class): void {
    $prefix = 'Pslms\\Enrolment\\';
    if (!str_starts_with($class, $prefix)) { return; }
    $file = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) { require_once $file; }
});
use Pslms\Enrolment\Application\EnrolFromOrderHandler;
use Pslms\Enrolment\Infrastructure\Install\EnrolmentInstaller;
class Pslms_Enrolment extends Module
{
    public function __construct()
    {
        $this->name = 'pslms_enrolment';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'TeuSoftware';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '9.2.0', 'max' => '9.2.99'];
        parent::__construct();
        $this->displayName = $this->trans('PSLMS Enrolment', [], 'Modules.Pslmsenrolment.Admin');
        $this->description = $this->trans('Course enrolment by order, manual, cohort, meta and self enrolment.', [], 'Modules.Pslmsenrolment.Admin');
    }
    public function install(): bool
    {
        foreach (['pslms_core', 'pslms_identity'] as $dependency) {
            if (!Module::isInstalled($dependency) || !Module::isEnabled($dependency)) {
                $this->_errors[] = $this->trans('Install and enable %module% first.', ['%module%' => $dependency], 'Modules.Pslmsenrolment.Admin');
                return false;
            }
        }
        return parent::install()
            && $this->registerHook('actionValidateOrder')
            && $this->registerHook('moduleRoutes')
            && (new EnrolmentInstaller($this->get('doctrine.dbal.default_connection')))->install();
    }
    public function uninstall(): bool { return parent::uninstall(); }
    public function hookModuleRoutes(): array
    {
        return [
            'pslms_enrolment_my_courses' => ['controller'=>'mycourses','rule'=>'meus-cursos','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_enrolment']],
            'pslms_enrolment_self' => ['controller'=>'selfenrol','rule'=>'meus-cursos/autoinscricao','keywords'=>[],'params'=>['fc'=>'module','module'=>'pslms_enrolment']],
        ];
    }
    /** Hook fino: delega para o handler Symfony. Sem regra aqui. */
    public function hookActionValidateOrder(array $params): void
    {
        $order = $params['order'] ?? null;
        if ($order === null || empty($order->id)) { return; }
        $handler = $this->get(EnrolFromOrderHandler::class);
        if ($handler instanceof EnrolFromOrderHandler) {
            $handler((int)$order->id);
        }
    }
    public function isUsingNewTranslationSystem(): bool { return true; }
}
