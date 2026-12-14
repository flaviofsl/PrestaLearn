<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
use Pslms\Activities\Domain\Port\AuditLoggerInterface;
final class ActivityService {
    public function __construct(
        private readonly ActivityRepositoryInterface $repository,
        private readonly ActivityTypeRegistry $registry,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function create(Activity $activity,?int $actorId): Activity {
        $activity->content=$this->sanitizeContent($activity->content);
        $this->registry->validateContent($activity->type,$activity->content);
        $id=$this->repository->save($activity);
        $saved=new Activity($activity->shopId,$activity->courseId,$activity->sectionId,$activity->type,$activity->title,$activity->summary,$activity->content,$activity->position,$activity->visible,$activity->completionMode,$id);
        $this->audit->log($activity->shopId,'employee',$actorId,'activity.created','activity',$id,['type'=>$activity->type,'course_id'=>$activity->courseId]);
        return $saved;
    }
    public function archive(int $shopId,int $activityId,?int $actorId): void {
        $this->repository->archive($shopId,$activityId);
        $this->audit->log($shopId,'employee',$actorId,'activity.archived','activity',$activityId);
    }
    /** Remove script e handler inline de HTML de autor. Conteudo continua sendo de admin confiavel. */
    private function sanitizeContent(array $content): array {
        foreach ($content as $key=>$value) {
            if (is_array($value)) { $content[$key]=$this->sanitizeContent($value); continue; }
            if (is_string($value) && str_contains((string)$key,'html')) {
                $clean=strip_tags($value,'<p><br><strong><em><ul><ol><li><a><blockquote><code><pre><h2><h3><h4><img>');
                $clean=preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i','',$clean) ?? $clean;
                $content[$key]=preg_replace('/href\s*=\s*(\"|\')\s*javascript:[^\"\']*\1/i','href="#"',$clean) ?? $clean;
            }
        }
        return $content;
    }
    /** Percentual de atividades visiveis concluidas. Subsection nao conta. */
    public function progressPercent(int $shopId,int $courseId,int $customerId): int {
        $activities=array_filter($this->repository->listForCourse($shopId,$courseId,true),fn(Activity $a):bool=>$a->type!=='subsection'&&$a->completionMode!=='none');
        if ($activities===[]) { return 0; }
        $completions=$this->repository->completionsForCustomer($shopId,$courseId,$customerId);
        $done=0;
        foreach ($activities as $activity) {
            if ($activity->id!==null && isset($completions[$activity->id]) && $completions[$activity->id]->isCompleted()) { $done++; }
        }
        return (int)round(($done/count($activities))*100);
    }
}
