<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\Port\AuditLoggerInterface;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
final class SuspendEnrolmentHandler {
    public function __construct(private readonly EnrolmentRepositoryInterface $repository, private readonly AuditLoggerInterface $audit) {}
    public function __invoke(int $shopId,int $enrolmentId,?int $actorId,string $reason=''): void {
        $this->repository->updateStatus($shopId,$enrolmentId,'suspended');
        $this->audit->log($shopId,'employee',$actorId,'enrolment.suspended','enrolment',$enrolmentId,['reason'=>$reason]);
    }
}
