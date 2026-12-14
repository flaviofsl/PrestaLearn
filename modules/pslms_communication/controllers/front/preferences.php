<?php
declare(strict_types=1);
use Pslms\Communication\Infrastructure\Doctrine\DoctrineCommunicationRepository;
class Pslms_CommunicationPreferencesModuleFrontController extends ModuleFrontController
{
    public $auth = true;
    public function initContent(): void
    {
        parent::initContent();
        $shopId=(int)$this->context->shop->id; $customerId=(int)$this->context->customer->id;
        $repository=new DoctrineCommunicationRepository($this->getContainer()->get('doctrine.dbal.default_connection'));
        if (Tools::isSubmit('save_preferences')) {
            foreach (['email','whatsapp','internal'] as $channel) {
                $repository->savePreference($shopId,$customerId,$channel,(bool)Tools::getValue('pref_'.$channel));
            }
        }
        $this->context->smarty->assign(['pslmsPreferences'=>[
            'email'=>$repository->preference($shopId,$customerId,'email'),
            'whatsapp'=>$repository->preference($shopId,$customerId,'whatsapp'),
            'internal'=>$repository->preference($shopId,$customerId,'internal'),
        ]]);
        $this->setTemplate('module:pslms_communication/views/templates/front/preferences.tpl');
    }
}
