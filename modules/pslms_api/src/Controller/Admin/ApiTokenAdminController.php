<?php
declare(strict_types=1);
namespace Pslms\Api\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Api\Domain\ApiTokenService;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class ApiTokenAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly ApiRepositoryInterface $repository,
        private readonly ApiTokenService $tokenService,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_api/views/templates/admin/tokens.html.twig',[
            'tokens'=>$this->repository->tokens($shopId),
            'scopes'=>ApiTokenService::SCOPES,
            'createdToken'=>$this->consumeCreatedToken($request),
        ]);
    }
    private function consumeCreatedToken(Request $request): ?string {
        $token=$request->getSession()->get('pslms_created_api_token');
        $request->getSession()->remove('pslms_created_api_token');
        return is_string($token)?$token:null;
    }
    public function create(Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $scopes=$request->request->all('scopes');
        $created=$this->tokenService->create($shopId,(string)$request->request->get('name'),is_array($scopes)?$scopes:[],(int)$request->request->get('rate_limit',120),(string)$request->request->get('allowed_ips',''),(int)($this->getContext()->employee->id??0));
        $request->getSession()->set('pslms_created_api_token',$created['token']);
        $this->addFlash('success','Token created. Copy it now, it will not be shown again after leaving this page.');
        return $this->redirectToRoute('pslms_api_admin_tokens');
    }
    public function revoke(int $id): RedirectResponse {
        $this->tokenService->revoke((int)$this->getContext()->shop->id,$id,(int)($this->getContext()->employee->id??0));
        return $this->redirectToRoute('pslms_api_admin_tokens');
    }
}
