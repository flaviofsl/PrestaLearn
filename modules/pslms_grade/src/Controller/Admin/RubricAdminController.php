<?php
declare(strict_types=1);
namespace Pslms\Grade\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
use Pslms\Grade\Domain\Port\RubricRepositoryInterface;
use Pslms\Grade\Domain\Rubric;
use Pslms\Grade\Domain\RubricGradingService;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class RubricAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly RubricRepositoryInterface $rubrics,
        private readonly GradeRepositoryInterface $grades,
        private readonly RubricGradingService $service,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        $rubricId=(int)$request->query->get('rubric_id',0);
        return $this->render('@Modules/pslms_grade/views/templates/admin/rubrics.html.twig',[
            'courseId'=>$courseId,
            'rubrics'=>$courseId>0?$this->rubrics->rubrics($shopId,$courseId):[],
            'selected'=>$rubricId>0?$this->rubrics->find($shopId,$rubricId):null,
            'items'=>$courseId>0?$this->grades->items($shopId,$courseId):[],
            'gradings'=>$courseId>0?$this->rubrics->gradings($shopId,$courseId):[],
            'result'=>$request->query->get('result'),
        ]);
    }
    public function create(Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->request->get('course_id');
        $kind=(string)$request->request->get('kind','rubric');
        $criteria=RubricGradingService::criteriaFromText($kind,(string)$request->request->get('criteria'));
        $id=$this->service->create(new Rubric($shopId,$courseId,(string)$request->request->get('title'),$kind,$criteria),(int)$this->getContext()->employee->id);
        $this->addFlash('success','Rubric created.');
        return $this->redirectToRoute('pslms_grade_admin_rubrics',['course_id'=>$courseId,'rubric_id'=>$id]);
    }
    public function grade(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $selections=[];
        foreach ((array)$request->request->all('selections') as $index=>$value) {
            $selections[(int)$index]=is_numeric($value)?(float)$value:0;
        }
        $itemId=(int)$request->request->get('item_id',0);
        $activityId=(int)$request->request->get('activity_id',0);
        $result=$this->service->grade(
            $shopId,$id,(int)$request->request->get('customer_id'),$selections,
            (string)$request->request->get('feedback',''),
            $itemId>0?$itemId:null,$activityId>0?$activityId:null,
            (int)$this->getContext()->employee->id
        );
        $rubric=$this->rubrics->find($shopId,$id);
        $this->addFlash('success',sprintf('Graded %.2f of %.2f (%.2f%%).',$result['points'],$result['max_points'],$result['percent']));
        return $this->redirectToRoute('pslms_grade_admin_rubrics',['course_id'=>$rubric?->courseId??0,'rubric_id'=>$id]);
    }
}
