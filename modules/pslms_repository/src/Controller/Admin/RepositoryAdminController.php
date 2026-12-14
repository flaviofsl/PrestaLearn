<?php
declare(strict_types=1);
namespace Pslms\Repository\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Repository\Domain\Port\FileRepositoryInterface;
use Pslms\Repository\Domain\RepositoryService;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class RepositoryAdminController extends FrameworkBundleAdminController {
    public function __construct(
        private readonly FileRepositoryInterface $repository,
        private readonly RepositoryService $service,
    ) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_repository/views/templates/admin/repository.html.twig',[
            'courseId'=>$courseId,
            'files'=>$courseId>0?$this->repository->files($shopId,$courseId):[],
        ]);
    }
    public function upload(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $file=$request->files->get('file');
        if ($file instanceof UploadedFile) {
            $record=$this->service->storeUpload((int)$this->getContext()->shop->id,$courseId,null,(string)$request->request->get('context','course_material'),$file->getPathname(),$file->getClientOriginalName(),$file->getMimeType() ?? 'application/octet-stream',(int)$this->getContext()->employee->id);
            $this->addFlash('success','File uploaded with ID '.$record->id.'. Use file_id in resource, folder or assign content.');
        }
        return $this->redirectToRoute('pslms_repository_admin_index',['course_id'=>$courseId]);
    }
    public function uploadPackage(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $activityId=(int)$request->request->get('activity_id',0);
        $file=$request->files->get('file');
        if ($file instanceof UploadedFile) {
            $result=$this->service->storePackage((int)$this->getContext()->shop->id,$courseId,$activityId>0?$activityId:null,(string)$request->request->get('type','scorm'),$file->getPathname(),$file->getClientOriginalName(),$file->getMimeType() ?? 'application/zip',(int)$this->getContext()->employee->id);
            $this->addFlash('success','Package stored with ID '.$result['package_id'].' and launch '.$result['launch_path'].'. Use package_id in scorm, imscp or h5pactivity content.');
        }
        return $this->redirectToRoute('pslms_repository_admin_index',['course_id'=>$courseId]);
    }
}
