<?php
declare(strict_types=1);
use Pslms\Identity\Domain\IdentityProfileService;
use Pslms\Identity\Infrastructure\Doctrine\DoctrineProfileRepository;
use Pslms\Identity\Infrastructure\PrestaShop\CurrentStudentResolver;
/** Adaptador fino de rota front. Regra fica no servico de dominio. */
class Pslms_IdentityProfileModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $resolver = new CurrentStudentResolver();
        $customerId = $resolver->requireCustomerId();
        $shopId = $resolver->shopId();
        $connection = $this->getContainer()->get('doctrine.dbal.default_connection');
        $service = new IdentityProfileService(new DoctrineProfileRepository($connection));
        $fallback = trim((string)$this->context->customer->firstname . ' ' . (string)$this->context->customer->lastname);
        $profile = $service->ensureProfile($shopId, $customerId, $fallback);
        if (Tools::isSubmit('submitPslmsProfile')) {
            $profile = $service->updateProfile(
                $profile,
                (string)Tools::getValue('display_name'),
                (string)Tools::getValue('bio'),
                (string)Tools::getValue('timezone'),
                (string)Tools::getValue('locale')
            );
            $this->success[] = $this->trans('Learning profile updated.', [], 'Modules.Pslmsidentity.Shop');
        }
        $this->context->smarty->assign(['pslmsProfile' => $profile]);
        $this->setTemplate('module:pslms_identity/views/templates/front/profile.tpl');
    }
}
