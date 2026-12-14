<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
use Pslms\Enrolment\Domain\Port\AuditLoggerInterface;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
use Pslms\Enrolment\Domain\Port\EventRecorderInterface;
final class EnrolmentService {
    public function __construct(
        private readonly EnrolmentRepositoryInterface $repository,
        private readonly AuditLoggerInterface $audit,
        private readonly EventRecorderInterface $events,
    ) {}
    public function enrol(
        int $shopId,int $courseId,int $customerId,string $method,string $sourceType,string $sourceId,
        ?int $accessDays, ?int $orderId=null, ?int $orderDetailId=null, ?\DateTimeImmutable $now=null,
        string $actorType='system', ?int $actorId=null
    ): Enrolment {
        $now ??= new \DateTimeImmutable('now');
        $existing = $this->repository->findByIdempotencyKey($shopId,$courseId,$customerId,$method,$sourceType,$sourceId);
        if ($existing !== null) { return $existing; }
        $endsAt = $accessDays === null ? null : $now->modify('+'.$accessDays.' days');
        $enrolment = new Enrolment($shopId,$courseId,$customerId,$method,Enrolment::STATUS_ACTIVE,$sourceType,$sourceId,$orderId,$orderDetailId,$now,$endsAt);
        $id = $this->repository->save($enrolment);
        $saved = new Enrolment($shopId,$courseId,$customerId,$method,Enrolment::STATUS_ACTIVE,$sourceType,$sourceId,$orderId,$orderDetailId,$now,$endsAt,$id);
        $this->audit->log($shopId,$actorType,$actorId,'enrolment.created','enrolment',$id,['course_id'=>$courseId,'customer_id'=>$customerId,'method'=>$method]);
        $this->events->record($shopId,'StudentEnrolled',['enrolment_id'=>$id,'course_id'=>$courseId,'customer_id'=>$customerId,'method'=>$method]);
        return $saved;
    }
}
