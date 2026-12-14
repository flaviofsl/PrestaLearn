<?php
declare(strict_types=1);
namespace Pslms\Activities\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\ActivityService;
use Pslms\Activities\Domain\ActivityTypeRegistry;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
use Pslms\Activities\Domain\Port\Wave3RepositoryInterface;
use Pslms\Activities\Domain\Wave3Service;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class ActivityAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
        private readonly ActivityService $service,
        private readonly ActivityTypeRegistry $registry,
        private readonly Wave3RepositoryInterface $wave3Repository,
        private readonly Wave3Service $wave3Service,
    ) {}
    public function index(): Response {
        return $this->render('@Modules/pslms_activities/views/templates/admin/activities.html.twig',[
            'activities'=>$this->repository->listByShop((int)$this->getContext()->shop->id),
            'types'=>$this->registry->types(),
        ]);
    }
    public function create(Request $request): RedirectResponse {
        $type=(string)$request->request->get('type');
        $contentJson=(string)$request->request->get('content_json','{}');
        $content=json_decode($contentJson,true);
        if (!is_array($content)) { throw new \InvalidArgumentException('Content must be valid JSON.'); }
        $activity=new Activity(
            (int)$this->getContext()->shop->id,
            (int)$request->request->get('course_id'),
            (int)$request->request->get('section_id',0),
            $type,
            (string)$request->request->get('title'),
            (string)$request->request->get('summary',''),
            $content,
            (int)$request->request->get('position',0),
            true,
            (string)$request->request->get('completion_mode',$this->registry->defaultCompletionMode($type))
        );
        $this->service->create($activity,(int)$this->getContext()->employee->id);
        $this->addFlash('success','Activity created.');
        return $this->redirectToRoute('pslms_activities_admin_index');
    }
    public function assignSubmissions(int $id): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $activity=$this->repository->find($shopId,$id);
        return $this->render('@Modules/pslms_activities/views/templates/admin/assign_submissions.html.twig',[
            'activity'=>$activity,
            'submissions'=>$this->wave3Repository->assignSubmissions($shopId,$id),
        ]);
    }
    public function gradeAssign(int $id,int $submissionId,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $activity=$this->repository->find($shopId,$id);
        if ($activity!==null) {
            $this->wave3Service->gradeAssignment($activity,$submissionId,(float)$request->request->get('grade'),(string)$request->request->get('feedback',''),(int)$this->getContext()->employee->id);
        }
        return $this->redirectToRoute('pslms_activities_admin_assign_submissions',['id'=>$id]);
    }
    public function archive(int $id): RedirectResponse {
        $this->service->archive((int)$this->getContext()->shop->id,$id,(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_activities_admin_index');
    }
}
