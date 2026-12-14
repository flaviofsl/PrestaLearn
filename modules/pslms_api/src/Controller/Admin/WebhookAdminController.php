<?php
declare(strict_types=1);
namespace Pslms\Api\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Api\Domain\Port\WebhookRepositoryInterface;
use Pslms\Api\Domain\WebhookSecretCipher;
use Pslms\Api\Domain\WebhookService;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class WebhookAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly WebhookRepositoryInterface $repository,
        private readonly WebhookService $webhooks,
        private readonly WebhookSecretCipher $cipher,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $secret=$request->getSession()->get('pslms_created_webhook_secret');
        $request->getSession()->remove('pslms_created_webhook_secret');
        return $this->render('@Modules/pslms_api/views/templates/admin/webhooks.html.twig',[
            'endpoints'=>$this->repository->endpoints($shopId),
            'deliveries'=>$this->repository->recentDeliveries($shopId),
            'events'=>WebhookService::EVENTS,
            'keyConfigured'=>$this->cipher->isConfigured(),
            'createdSecret'=>is_string($secret)?$secret:null,
        ]);
    }
    public function create(Request $request): RedirectResponse {
        $events=$request->request->all('events');
        $created=$this->webhooks->createEndpoint((int)$this->getContext()->shop->id,(string)$request->request->get('name'),(string)$request->request->get('url'),is_array($events)?$events:[],(int)($this->getContext()->employee->id??0));
        $request->getSession()->set('pslms_created_webhook_secret',$created['secret']);
        $this->addFlash('success','Webhook created. Copy the secret now.');
        return $this->redirectToRoute('pslms_api_admin_webhooks');
    }
    public function test(int $id): RedirectResponse {
        $this->webhooks->testEndpoint((int)$this->getContext()->shop->id,$id,(int)($this->getContext()->employee->id??0));
        return $this->redirectToRoute('pslms_api_admin_webhooks');
    }
    public function deactivate(int $id): RedirectResponse {
        $this->repository->deactivateEndpoint((int)$this->getContext()->shop->id,$id);
        return $this->redirectToRoute('pslms_api_admin_webhooks');
    }
    public function dispatch(): RedirectResponse {
        $result=$this->webhooks->dispatch((int)$this->getContext()->shop->id);
        $this->addFlash('success',sprintf('Queued %d, sent %d, retried %d, failed %d.',$result['queued'],$result['sent'],$result['retried'],$result['failed']));
        return $this->redirectToRoute('pslms_api_admin_webhooks');
    }
}
