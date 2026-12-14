<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Enrolment\Application\CancelEnrolmentHandler;
use Pslms\Enrolment\Application\EnrolFromOrderHandler;
use Pslms\Enrolment\Application\ManualEnrolHandler;
use Pslms\Enrolment\Application\SuspendEnrolmentHandler;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class EnrolmentAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly EnrolmentRepositoryInterface $repository,
        private readonly ManualEnrolHandler $manual,
        private readonly EnrolFromOrderHandler $fromOrder,
        private readonly SuspendEnrolmentHandler $suspend,
        private readonly CancelEnrolmentHandler $cancel,
    ) {}
    public function index(): Response {
        return $this->render('@Modules/pslms_enrolment/views/templates/admin/enrolments.html.twig',['enrolments'=>$this->repository->listByShop((int)$this->getContext()->shop->id)]);
    }
    public function manual(Request $request): RedirectResponse {
        ($this->manual)((int)$this->getContext()->shop->id,(int)$request->request->get('course_id'),(int)$request->request->get('customer_id'),(int)$this->getContext()->employee->id);
        $this->addFlash('success','Enrolment created.');
        return $this->redirectToRoute('pslms_enrolment_admin_index');
    }
    public function reprocessOrder(Request $request): RedirectResponse {
        $created=($this->fromOrder)((int)$request->request->get('order_id'));
        $this->addFlash('success',sprintf('Order reprocessed. %d enrolment(s) found or created.',count($created)));
        return $this->redirectToRoute('pslms_enrolment_admin_index');
    }
    public function suspend(int $id,Request $request): RedirectResponse {
        ($this->suspend)((int)$this->getContext()->shop->id,$id,(int)$this->getContext()->employee->id,(string)$request->request->get('reason',''));
        return $this->redirectToRoute('pslms_enrolment_admin_index');
    }
    public function cancel(int $id,Request $request): RedirectResponse {
        ($this->cancel)((int)$this->getContext()->shop->id,$id,(int)$this->getContext()->employee->id,(string)$request->request->get('reason',''));
        return $this->redirectToRoute('pslms_enrolment_admin_index');
    }
}
