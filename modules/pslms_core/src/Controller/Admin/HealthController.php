<?php
declare(strict_types=1);
namespace Pslms\Core\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Symfony\Component\HttpFoundation\JsonResponse;
final class HealthController extends FrameworkBundleAdminController {
    public function index(): JsonResponse {
        return new JsonResponse(['module' => 'pslms_core', 'status' => 'ok']);
    }
}
