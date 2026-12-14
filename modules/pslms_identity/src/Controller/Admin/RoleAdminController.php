<?php
declare(strict_types=1);
namespace Pslms\Identity\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Identity\Application\GrantRoleHandler;
use Pslms\Identity\Application\RevokeRoleHandler;
use Pslms\Identity\Domain\Port\RoleRepositoryInterface;
use Pslms\Identity\Domain\RoleAssignment;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class RoleAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly RoleRepositoryInterface $roles,
        private readonly GrantRoleHandler $grantRole,
        private readonly RevokeRoleHandler $revokeRole,
    ) {}
    public function index(): Response {
        $shopId = (int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_identity/views/templates/admin/roles.html.twig', [
            'roles' => $this->roles->listByShop($shopId),
        ]);
    }
    public function grant(Request $request): RedirectResponse {
        $shopId = (int)$this->getContext()->shop->id;
        $assignment = new RoleAssignment(
            $shopId,
            (int)$request->request->get('customer_id'),
            (string)$request->request->get('role'),
            (int)$request->request->get('course_id', 0),
            (int)$this->getContext()->employee->id,
        );
        ($this->grantRole)($assignment, (int)$this->getContext()->employee->id);
        $this->addFlash('success', 'Role granted.');
        return $this->redirectToRoute('pslms_identity_admin_roles');
    }
    public function revoke(int $id): RedirectResponse {
        $shopId = (int)$this->getContext()->shop->id;
        ($this->revokeRole)($shopId, $id, (int)$this->getContext()->employee->id);
        $this->addFlash('success', 'Role revoked.');
        return $this->redirectToRoute('pslms_identity_admin_roles');
    }
}
