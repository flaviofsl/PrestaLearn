<?php
declare(strict_types=1);
namespace Pslms\Course\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Course\Application\CreateCourseHandler;
use Pslms\Course\Application\LinkCourseToProductHandler;
use Pslms\Course\Application\UpdateCourseHandler;
use Pslms\Course\Domain\Course;
use Pslms\Course\Domain\CourseCategory;
use Pslms\Course\Domain\CourseSection;
use Pslms\Course\Domain\CourseService;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class CourseAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly CreateCourseHandler $createCourse,
        private readonly UpdateCourseHandler $updateCourse,
        private readonly LinkCourseToProductHandler $linkProduct,
        private readonly CourseService $service,
    ) {}
    public function index(): Response {
        $shopId=(int)$this->getContext()->shop->id;
        return $this->render('@Modules/pslms_course/views/templates/admin/courses.html.twig',[
            'courses'=>$this->courses->listByShop($shopId),
            'categories'=>$this->courses->categories($shopId),
        ]);
    }
    public function create(Request $request): RedirectResponse {
        ($this->createCourse)($this->courseFromRequest($request,null),(int)$this->getContext()->employee->id);
        $this->addFlash('success','Course created.');
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function update(int $id,Request $request): RedirectResponse {
        ($this->updateCourse)($this->courseFromRequest($request,$id),(int)$this->getContext()->employee->id);
        $this->addFlash('success','Course updated.');
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function archive(int $id): RedirectResponse {
        $this->service->archive((int)$this->getContext()->shop->id,$id,(int)$this->getContext()->employee->id);
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function linkProduct(int $id,Request $request): RedirectResponse {
        ($this->linkProduct)((int)$this->getContext()->shop->id,$id,(int)$request->request->get('product_id'),(int)$request->request->get('product_attribute_id',0),(int)$this->getContext()->employee->id);
        $this->addFlash('success','Product linked to course.');
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function unlinkProduct(int $id,Request $request): RedirectResponse {
        $this->courses->unlinkProduct((int)$this->getContext()->shop->id,$id,(int)$request->request->get('product_id'),(int)$request->request->get('product_attribute_id',0));
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function createSection(int $id,Request $request): RedirectResponse {
        $this->courses->saveSection(new CourseSection((int)$this->getContext()->shop->id,$id,(string)$request->request->get('title'),(string)$request->request->get('summary',''),(int)$request->request->get('position',0),true));
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    public function createCategory(Request $request): RedirectResponse {
        $this->courses->saveCategory(new CourseCategory((int)$this->getContext()->shop->id,(string)$request->request->get('title'),(string)$request->request->get('slug','')));
        return $this->redirectToRoute('pslms_course_admin_index');
    }
    private function courseFromRequest(Request $request,?int $id): Course {
        $accessDays=$request->request->get('access_days');
        $workload=$request->request->get('workload_minutes');
        return new Course(
            (int)$this->getContext()->shop->id,
            (string)$request->request->get('code'),
            (string)$request->request->get('slug',''),
            (string)$request->request->get('title'),
            (string)$request->request->get('summary',''),
            (string)$request->request->get('format','topics'),
            (bool)$request->request->get('visible',true),
            null,null,
            $workload===''||$workload===null?null:(int)$workload,
            $accessDays===''||$accessDays===null?null:(int)$accessDays,
            $id
        );
    }
}
