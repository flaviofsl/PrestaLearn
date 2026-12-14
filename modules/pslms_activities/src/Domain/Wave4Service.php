<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
use Pslms\Activities\Domain\Port\Wave4RepositoryInterface;
final class Wave4Service {
    public function __construct(private readonly Wave4RepositoryInterface $repository) {}
    /**
     * Registra evento de rastreamento SCORM/H5P/LTI. Retorna true quando conclui a atividade.
     * @param array<string,mixed> $event
     */
    public function recordTracking(Activity $activity,int $customerId,array $event): bool {
        if (!in_array($activity->type,['scorm','imscp','h5pactivity','lti','bigbluebuttonbn'],true)) { throw new \DomainException('Activity type mismatch.'); }
        if ($activity->id===null) { throw new \DomainException('Activity id is required.'); }
        $status=$this->normalizeStatus($activity->type,$event);
        $score=isset($event['score'])&&is_numeric($event['score'])?(float)$event['score']:null;
        $maxScore=isset($event['max_score'])&&is_numeric($event['max_score'])?(float)$event['max_score']:null;
        if ($activity->type==='scorm' && $score!==null && $maxScore===null) { $maxScore=100.0; }
        $existing=$this->repository->findTracking($activity->shopId,$activity->id,$customerId);
        $tracking=new ExternalTracking(
            $activity->shopId,$activity->id,$activity->courseId,$customerId,$activity->type,
            $existing!==null&&$existing->isComplete()&&$status==='in_progress'?$existing->status:$status,
            $score ?? $existing?->score,
            $maxScore ?? $existing?->maxScore,
            (string)($event['suspend_data']??$existing?->suspendData??''),
            $event,
            $existing?->id
        );
        $this->repository->saveTracking($tracking);
        return $tracking->isComplete();
    }
    /** @param array<string,mixed> $event */
    private function normalizeStatus(string $type,array $event): string {
        $raw=strtolower(trim((string)($event['status']??$event['lesson_status']??$event['completion_status']??'')));
        if (in_array($raw,['completed','complete'],true)) { return 'completed'; }
        if (in_array($raw,['passed','pass'],true)) { return 'passed'; }
        if (in_array($raw,['failed','fail'],true)) { return 'failed'; }
        if (!empty($event['completed'])) { return 'completed'; }
        if ($type==='bigbluebuttonbn' && ($event['action']??'')==='join') { return 'completed'; }
        return 'in_progress';
    }
}
