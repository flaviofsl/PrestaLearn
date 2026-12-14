<?php
declare(strict_types=1);
namespace Pslms\Core\Controller\Admin;
use Pslms\Core\Domain\CustomField\CustomFieldDefinition;
use Pslms\Core\Domain\CustomField\CustomFieldService;
use Pslms\Core\Infrastructure\PrestaShop\ShopContextResolver;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
/** Tela admin de disponibilidade e campo customizado/profilefield. */
final class CoreToolsAdminController {
    public function __construct(private readonly Environment $twig,private readonly ShopContextResolver $shop,private readonly CustomFieldService $fields) {}
    public function index(Request $request): Response {
        $entityType=(string)$request->query->get('entity_type','profile');
        return new Response($this->twig->render('@Modules/pslms_core/views/templates/admin/core_tools.html.twig',[
            'entity_type'=>$entityType,
            'definitions'=>$this->fields->definitions($this->shop->shopId(),$entityType),
            'availability_types'=>['date','profile','completion','grade','group','grouping'],
        ]));
    }
    public function createField(Request $request): RedirectResponse {
        $entityType=(string)$request->request->get('entity_type','profile');
        $this->fields->define($this->shop->shopId(),new CustomFieldDefinition(
            $entityType,(string)$request->request->get('code'),(string)$request->request->get('type','text'),
            (string)$request->request->get('label'),(bool)$request->request->get('required')
        ));
        return new RedirectResponse('/pslms/core/tools?entity_type='.urlencode($entityType));
    }
}
