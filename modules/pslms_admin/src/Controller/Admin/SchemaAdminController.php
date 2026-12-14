<?php
declare(strict_types=1);
namespace Pslms\Admin\Controller\Admin;
use Pslms\Admin\Domain\SchemaCheckService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
final class SchemaAdminController {
    public function __construct(private readonly Environment $twig,private readonly SchemaCheckService $schema) {}
    public function index(Request $request): Response {
        $missing=$this->schema->missingTables();
        if ($request->query->get('format')==='json') {
            return new JsonResponse(['expected'=>count(SchemaCheckService::EXPECTED_TABLES),'missing'=>$missing]);
        }
        return new Response($this->twig->render('@Modules/pslms_admin/views/templates/admin/schema.html.twig',[
            'expected'=>count(SchemaCheckService::EXPECTED_TABLES),'missing'=>$missing,
        ]));
    }
    public function repair(): JsonResponse {
        return new JsonResponse($this->schema->repair());
    }
}
