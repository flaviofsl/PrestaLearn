<?php
declare(strict_types=1);
namespace Pslms\Grade\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Grade\Domain\GradeCategory;
use Pslms\Grade\Domain\GradeItem;
use Pslms\Grade\Domain\GradeSyncService;
use Pslms\Grade\Domain\GradebookService;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
final class GradeAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly GradeRepositoryInterface $repository,
        private readonly GradebookService $gradebook,
        private readonly GradeSyncService $syncService,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_grade/views/templates/admin/grades.html.twig',[
            'courseId'=>$courseId,
            'categories'=>$courseId>0?$this->repository->categories($shopId,$courseId):[],
            'items'=>$courseId>0?$this->repository->items($shopId,$courseId):[],
            'grades'=>$courseId>0?$this->repository->gradesForCourse($shopId,$courseId):[],
        ]);
    }
    public function createCategory(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $this->gradebook->createCategory(new GradeCategory((int)$this->getContext()->shop->id,$courseId,(string)$request->request->get('title'),(string)$request->request->get('aggregation','weighted_mean'),(float)$request->request->get('weight',1),(int)$request->request->get('position',0)),(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_grade_admin_index',['course_id'=>$courseId]);
    }
    public function createItem(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $this->gradebook->createItem(new GradeItem((int)$this->getContext()->shop->id,$courseId,(int)$request->request->get('category_id',0),null,'manual',(string)$request->request->get('title'),(float)$request->request->get('max_grade',100),(float)$request->request->get('weight',1),true),(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_grade_admin_index',['course_id'=>$courseId]);
    }
    public function saveGrade(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $this->gradebook->saveManualGrade($shopId,$id,(int)$request->request->get('customer_id'),(float)$request->request->get('grade'),(string)$request->request->get('feedback',''),(int)$this->getContext()->employee->id);
        $item=$this->repository->findItem($shopId,$id);
        return $this->redirectToRoute('pslms_grade_admin_index',['course_id'=>$item?->courseId??0]);
    }
    public function sync(): RedirectResponse {
        $count=$this->syncService->sync((int)$this->getContext()->shop->id,(int)$this->getContext()->employee->id);
        $this->addFlash('success',sprintf('Synced %d grades.',$count));
        return $this->redirectToRoute('pslms_grade_admin_index');
    }
    public function export(Request $request): StreamedResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        $items=[]; foreach($this->repository->items($shopId,$courseId) as $item){$items[$item->id]=$item;}
        $grades=$this->repository->gradesForCourse($shopId,$courseId);
        $response=new StreamedResponse(function() use ($courseId,$items,$grades): void {
            $out=fopen('php://output','w');
            fputcsv($out,['course_id','item_id','item_title','customer_id','grade','max_grade','percent','feedback','source','overridden']);
            foreach ($grades as $grade) {
                $item=$items[$grade->itemId]??null;
                fputcsv($out,[$courseId,$grade->itemId,$item?->title??'',$grade->customerId,$grade->grade,$item?->maxGrade??'', $item?round($grade->percent($item),2):'', $grade->feedback,$grade->source,$grade->overridden?1:0]);
            }
            fclose($out);
        });
        $response->headers->set('Content-Type','text/csv');
        $response->headers->set('Content-Disposition','attachment; filename="pslms-grades-course-'.$courseId.'.csv"');
        return $response;
    }
}
