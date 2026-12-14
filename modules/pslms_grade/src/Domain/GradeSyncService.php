<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
use Pslms\Grade\Domain\Port\ActivityGradeSourceInterface;
use Pslms\Grade\Domain\Port\AuditLoggerInterface;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
final class GradeSyncService {
    public function __construct(
        private readonly GradeRepositoryInterface $repository,
        private readonly ActivityGradeSourceInterface $source,
        private readonly AuditLoggerInterface $audit,
    ) {}
    /** Idempotente. Retorna quantas notas foram sincronizadas. */
    public function sync(int $shopId,?int $actorId=null): int {
        $count=0;
        foreach ($this->source->gradedActivities($shopId) as $row) {
            $item=$this->repository->findItemByActivity($shopId,$row['activity_id'],$row['type']);
            if ($item===null) {
                $itemId=$this->repository->saveItem(new GradeItem($shopId,$row['course_id'],0,$row['activity_id'],$row['type'],$row['title'],$row['max_grade'],1.0,true));
                $item=$this->repository->findItem($shopId,$itemId);
                if ($item===null) { continue; }
            }
            $this->repository->saveGrade(new Grade($shopId,$item->id??0,$row['course_id'],$row['customer_id'],$row['grade'],$row['feedback'],$row['type'],false),true);
            $count++;
        }
        $this->audit->log($shopId,'system',$actorId,'grade.sync','grade',null,['synced'=>$count]);
        return $count;
    }
}
