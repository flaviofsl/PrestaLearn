<?php
declare(strict_types=1);
namespace Pslms\Media\Controller\Admin;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;
use Pslms\Media\Domain\MediaItem;
use Pslms\Media\Domain\Port\MediaRepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
final class MediaAdminController extends FrameworkBundleAdminController {
    public function __construct(private readonly MediaRepositoryInterface $repository) {}
    public function index(Request $request): Response {
        $shopId=(int)$this->getContext()->shop->id;
        $courseId=(int)$request->query->get('course_id',0);
        return $this->render('@Modules/pslms_media/views/templates/admin/media.html.twig',[
            'courseId'=>$courseId,
            'items'=>$courseId>0?$this->repository->items($shopId,$courseId):[],
        ]);
    }
    public function create(Request $request): RedirectResponse {
        $courseId=(int)$request->request->get('course_id');
        $activityId=(int)$request->request->get('activity_id',0);
        $fileId=(int)$request->request->get('file_id',0);
        $this->repository->saveItem(new MediaItem(
            (int)$this->getContext()->shop->id,$courseId,(int)$request->request->get('section_id',0),
            $activityId>0?$activityId:null,(string)$request->request->get('title'),
            (string)$request->request->get('kind','video'),(string)$request->request->get('source_type','url'),
            $fileId>0?$fileId:null,(string)$request->request->get('source_url',''),
            (string)$request->request->get('poster_url',''),(int)$request->request->get('duration_seconds',0),
            (float)$request->request->get('completion_percent',90),true
        ));
        return $this->redirectToRoute('pslms_media_admin_index',['course_id'=>$courseId]);
    }
    public function addCaption(int $id,Request $request): RedirectResponse {
        $shopId=(int)$this->getContext()->shop->id;
        $item=$this->repository->findItem($shopId,$id);
        $this->repository->saveCaption($shopId,$id,(string)$request->request->get('language','pt-BR'),(string)$request->request->get('label','Portugues'),(string)$request->request->get('vtt_url'));
        return $this->redirectToRoute('pslms_media_admin_index',['course_id'=>$item?->courseId??0]);
    }
}
