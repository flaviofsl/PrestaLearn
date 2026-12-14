<?php
declare(strict_types=1);
namespace Pslms\Communication\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Communication\Domain\CommunicationService;
use Pslms\Communication\Domain\NotificationDispatcher;
use Pslms\Communication\Domain\NotificationTemplate;
use Pslms\Communication\Domain\Port\CommunicationRepositoryInterface;
use Pslms\Communication\Infrastructure\Doctrine\DeadlineReminderScanner;
use Pslms\Communication\Infrastructure\Doctrine\OutboxConsumer;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class CommunicationAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly CommunicationRepositoryInterface $repository,
        private readonly CommunicationService $communication,
        private readonly NotificationDispatcher $dispatcher,
        private readonly OutboxConsumer $outboxConsumer,
        private readonly DeadlineReminderScanner $deadlineScanner,
    ) {}
    public function index(): Response {
        $shopId=(int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_communication/views/templates/admin/communication.html.twig',[
            'templates'=>$this->repository->templates($shopId),
            'notifications'=>$this->repository->recent($shopId),
        ]);
    }
    public function saveTemplate(Request $request): RedirectResponse {
        $this->repository->saveTemplate(new NotificationTemplate((int)$this->getContext()->shop->id,(string)$request->request->get('event_name'),(string)$request->request->get('channel'),(string)$request->request->get('subject'),(string)$request->request->get('body'),(bool)$request->request->get('essential')));
        return $this->redirectToRoute('pslms_communication_admin_index');
    }
    public function sendManual(Request $request): RedirectResponse {
        $channels=array_values(array_filter(array_map('trim',explode(',',(string)$request->request->get('channels','email,internal')))));
        $this->communication->notify((int)$this->getContext()->shop->id,(int)$request->request->get('customer_id'),'ManualMessage',[
            'customer_name'=>'Aluno','body'=>(string)$request->request->get('body'),
        ],$channels,'manual:'.uniqid('',true));
        return $this->redirectToRoute('pslms_communication_admin_index');
    }
    public function dispatch(): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $this->outboxConsumer->consume($shopId);
        $this->deadlineScanner->scan($shopId);
        $result=$this->dispatcher->dispatch($shopId);
        $this->addFlash('success',sprintf('Sent %d, failed %d, skipped %d.',$result['sent'],$result['failed'],$result['skipped']));
        return $this->redirectToRoute('pslms_communication_admin_index');
    }
}
