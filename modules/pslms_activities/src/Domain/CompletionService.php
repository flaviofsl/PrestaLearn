<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
final class CompletionService {
    public function __construct(private readonly ActivityRepositoryInterface $repository) {}
    /** Idempotente: concluir de novo nao muda a primeira data. */
    public function complete(Activity $activity,int $customerId,?\DateTimeImmutable $now=null): Completion {
        if ($activity->id===null) { throw new \DomainException('Activity id is required.'); }
        $now ??= new \DateTimeImmutable('now');
        $existing=$this->repository->findCompletion($activity->shopId,$activity->id,$customerId);
        if ($existing!==null && $existing->isCompleted()) { return $existing; }
        $completion=new Completion($activity->shopId,$activity->id,$activity->courseId,$customerId,'completed',$now);
        $this->repository->saveCompletion($completion);
        return $completion;
    }
    public function markViewed(Activity $activity,int $customerId): ?Completion {
        if ($activity->completionMode!=='view') { return null; }
        return $this->complete($activity,$customerId);
    }
}
