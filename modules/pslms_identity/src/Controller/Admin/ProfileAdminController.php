<?php
declare(strict_types=1);
namespace Pslms\Identity\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Identity\Domain\Port\ProfileRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class ProfileAdminController extends FrameworkBundleAdminController {
    public function __construct(private readonly ProfileRepositoryInterface $profiles) {}
    public function index(Request $request): Response {
        $shopId = (int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_identity/views/templates/admin/profiles.html.twig', [
            'profiles' => $this->profiles->listByShop($shopId),
        ]);
    }
}
