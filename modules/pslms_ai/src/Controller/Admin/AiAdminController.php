<?php
declare(strict_types=1);
namespace Pslms\Ai\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Ai\Domain\AiAssistantService;
use Pslms\Ai\Domain\Port\AiProviderInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class AiAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly AiAssistantService $assistant,
        private readonly AiProviderInterface $provider,
    ) {}
    public function index(): Response {
        return $this->render('@Modules/pslms_ai/views/templates/admin/ai.html.twig',[
            'configured'=>$this->provider->isConfigured(),
            'provider'=>$this->provider->providerName(),
            'result'=>null,
        ]);
    }
    public function courseAssist(Request $request): Response {
        $action=(string)$request->request->get('action','summarize');
        $title=(string)$request->request->get('course_title');
        $content=(string)$request->request->get('content');
        $result=$action==='quiz'
            ? $this->assistant->draftQuiz($title,$content,(int)$request->request->get('question_count',5))
            : $this->assistant->summarizeCourse($title,$content);
        return $this->render('@Modules/pslms_ai/views/templates/admin/ai.html.twig',[
            'configured'=>$this->provider->isConfigured(),'provider'=>$this->provider->providerName(),'result'=>$result,
        ]);
    }
    public function editor(Request $request): Response {
        $result=$this->assistant->improveText((string)$request->request->get('text'),(string)$request->request->get('instruction','Improve clarity without changing meaning.'));
        return $this->render('@Modules/pslms_ai/views/templates/admin/ai.html.twig',[
            'configured'=>$this->provider->isConfigured(),'provider'=>$this->provider->providerName(),'result'=>$result,
        ]);
    }
}
