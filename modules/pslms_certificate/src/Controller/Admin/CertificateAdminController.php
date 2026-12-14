<?php
declare(strict_types=1);
namespace Pslms\Certificate\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Certificate\Domain\CertificateService;
use Pslms\Certificate\Domain\CompletionRule;
use Pslms\Certificate\Domain\Port\CertificateRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class CertificateAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly CertificateRepositoryInterface $repository,
        private readonly CertificateService $service,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_certificate/views/templates/admin/certificates.html.twig',[
            'courseId'=>$courseId,
            'rule'=>$courseId>0?$this->repository->findRule($shopId,$courseId):null,
            'completions'=>$this->repository->completions($shopId,$courseId>0?$courseId:null),
            'certificates'=>$this->repository->certificates($shopId,$courseId>0?$courseId:null),
        ]);
    }
    public function saveRule(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $minGrade=$request->request->get('min_grade_percent');
        $this->repository->saveRule(new CompletionRule(
            (int)$this->getContext()->shop->id,$courseId,
            (float)$request->request->get('activity_percent',100),
            $minGrade!==null&&$minGrade!==''?(float)$minGrade:null,
            (int)$request->request->get('min_days',0),
            (bool)$request->request->get('manual_approval'),
            (bool)$request->request->get('student_can_complete'),
            (bool)$request->request->get('auto_issue'),
            $this->ids((string)$request->request->get('required_activity_ids','')),
            $this->ids((string)$request->request->get('required_quiz_ids','')),
            $this->ids((string)$request->request->get('required_media_ids',''))
        ));
        return $this->redirectToRoute('pslms_certificate_admin_index',['course_id'=>$courseId]);
    }
    public function saveTemplate(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id',0);
        $this->repository->saveTemplate((int)$this->getContext()->shop->id,$courseId>0?$courseId:null,(string)$request->request->get('name'),(string)$request->request->get('html'));
        return $this->redirectToRoute('pslms_certificate_admin_index',['course_id'=>$courseId]);
    }
    public function recalculate(Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->request->get('course_id');
        $customerId=(int)$request->request->get('customer_id',0);
        $manual=(bool)$request->request->get('manual_approved');
        if ($customerId>0) {
            $result=$this->service->recalculate($shopId,$courseId,$customerId,'admin',$manual);
            $this->addFlash('success',$result['evaluation']->completed?'Student completed the course.':'Missing: '.implode(', ',$result['evaluation']->missing));
        } else {
            $completed=0;
            foreach ($this->repository->activeStudentIds($shopId,$courseId) as $id) {
                if ($this->service->recalculate($shopId,$courseId,$id,'admin',$manual)['evaluation']->completed) { $completed++; }
            }
            $this->addFlash('success','Completed students: '.$completed);
        }
        return $this->redirectToRoute('pslms_certificate_admin_index',['course_id'=>$courseId]);
    }
    public function issue(Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->request->get('course_id');
        $customerId=(int)$request->request->get('customer_id');
        $completionId=$this->repository->findCompletionId($shopId,$courseId,$customerId);
        if ($completionId===null) {
            $this->addFlash('error','Student has no course completion record.');
        } else {
            $certificate=$this->service->issue($shopId,$courseId,$customerId,$completionId);
            $this->addFlash('success','Certificate issued: '.$certificate->publicCode);
        }
        return $this->redirectToRoute('pslms_certificate_admin_index',['course_id'=>$courseId]);
    }
    public function revoke(int $id,Request $request): RedirectResponse {
        $this->service->revoke((int)$this->getContext()->shop->id,$id,(string)$request->request->get('reason'),(int)($this->getContext()->employee->id??0));
        return $this->redirectToRoute('pslms_certificate_admin_index');
    }
    public function reissue(int $id): RedirectResponse {
        $certificate=$this->service->reissue((int)$this->getContext()->shop->id,$id,(int)($this->getContext()->employee->id??0));
        $this->addFlash('success','Certificate reissued: '.$certificate->publicCode);
        return $this->redirectToRoute('pslms_certificate_admin_index');
    }
    /** @return int[] */
    private function ids(string $value): array {
        return array_values(array_filter(array_map('intval',preg_split('/[\s,]+/',$value)?:[])));
    }
}
