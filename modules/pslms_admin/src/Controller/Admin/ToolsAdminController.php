<?php
declare(strict_types=1);
namespace Pslms\Admin\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Admin\Domain\AdminToolsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class ToolsAdminController extends FrameworkBundleAdminController {
    public function __construct(private readonly AdminToolsService $tools) {}
    public function index(): Response {
        return $this->render('@Modules/pslms_admin/views/templates/admin/tools.html.twig',[
            'analytics'=>$this->tools->analytics((int)$this->getContext()->shop->id),
        ]);
    }
    public function privacyExport(int $customerId): JsonResponse {
        return new JsonResponse($this->tools->exportCustomerData((int)$this->getContext()->shop->id,$customerId));
    }
    public function privacyAnonymize(int $customerId): RedirectResponse {
        $this->tools->anonymizeCustomer((int)$this->getContext()->shop->id,$customerId);
        $this->addFlash('success','Customer LMS data anonymized.');
        return $this->redirectToRoute('pslms_admin_tools');
    }
    public function courseBackup(int $courseId): JsonResponse {
        return new JsonResponse($this->tools->backupCourse((int)$this->getContext()->shop->id,$courseId));
    }
    public function recycle(Request $request): RedirectResponse {
        $this->tools->recycle((int)$this->getContext()->shop->id,(string)$request->request->get('entity'),(int)$request->request->get('id'),(bool)$request->request->get('restore'));
        return $this->redirectToRoute('pslms_admin_tools');
    }
    public function importEnrolments(Request $request): RedirectResponse {
        $count=$this->tools->importEnrolmentsCsv((int)$this->getContext()->shop->id,(string)$request->request->get('csv'));
        $this->addFlash('success',sprintf('Imported %d enrolments.',$count));
        return $this->redirectToRoute('pslms_admin_tools');
    }
}
