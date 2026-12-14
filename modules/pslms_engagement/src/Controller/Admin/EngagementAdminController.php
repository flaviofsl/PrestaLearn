<?php
declare(strict_types=1);
namespace Pslms\Engagement\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Engagement\Domain\EngagementService;
use Pslms\Engagement\Infrastructure\Doctrine\DoctrineEngagementRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class EngagementAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly EngagementService $service,
        private readonly DoctrineEngagementRepository $repository,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_engagement/views/templates/admin/engagement.html.twig',[
            'courseId'=>$courseId,
            'events'=>$this->repository->events($shopId,$courseId?:null),
            'groups'=>$this->repository->groups($shopId,$courseId?:null),
            'badges'=>$this->repository->badges($shopId),
            'competencies'=>$this->repository->competencies($shopId,$courseId?:null),
        ]);
    }
    public function createEvent(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id',0);
        $this->service->createEvent((int)$this->getContext()->shop->id,$courseId?:null,null,null,
            (string)$request->request->get('title'),(string)$request->request->get('description',''),'course',
            new \DateTimeImmutable((string)$request->request->get('starts_at')));
        return $this->back($courseId);
    }
    public function createGroup(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $this->service->createGroup((int)$this->getContext()->shop->id,$courseId,(string)$request->request->get('title'),(string)$request->request->get('grouping',''));
        return $this->back($courseId);
    }
    public function addGroupMember(int $id,Request $request): RedirectResponse {
        $this->service->addGroupMember((int)$this->getContext()->shop->id,$id,(int)$request->request->get('customer_id'));
        return $this->back((int)$request->request->get('course_id',0));
    }
    public function createBadge(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id',0);
        $this->service->createBadge((int)$this->getContext()->shop->id,$courseId?:null,(string)$request->request->get('title'),
            (string)$request->request->get('description',''),(string)$request->request->get('criteria_type','manual'),(string)$request->request->get('criteria_value',''));
        return $this->back($courseId);
    }
    public function awardBadge(int $id,Request $request): RedirectResponse {
        $this->service->awardBadge((int)$this->getContext()->shop->id,$id,(int)$request->request->get('customer_id'),(string)$request->request->get('evidence',''));
        return $this->back((int)$request->request->get('course_id',0));
    }
    public function createCompetency(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id',0);
        $this->service->createCompetency((int)$this->getContext()->shop->id,$courseId?:null,null,
            (string)$request->request->get('code'),(string)$request->request->get('title'),(string)$request->request->get('description',''));
        return $this->back($courseId);
    }
    public function rateCompetency(int $id,Request $request): RedirectResponse {
        $this->service->rateCompetency((int)$this->getContext()->shop->id,$id,(int)$request->request->get('customer_id'),
            (string)$request->request->get('rating'),(string)$request->request->get('evidence',''),(int)$this->getContext()->employee->id);
        return $this->back((int)$request->request->get('course_id',0));
    }
    private function back(int $courseId): RedirectResponse {
        return $this->redirectToRoute('pslms_engagement_admin_index',['course_id'=>$courseId]);
    }
}
