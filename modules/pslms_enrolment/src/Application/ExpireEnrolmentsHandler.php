<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\Port\AuditLoggerInterface;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
final class ExpireEnrolmentsHandler {
    public function __construct(private readonly EnrolmentRepositoryInterface $repository, private readonly AuditLoggerInterface $audit) {}
    public function __invoke(?\DateTimeImmutable $now=null): int {
        $now ??= new \DateTimeImmutable('now');
        $count=0;
        foreach ($this->repository->listExpiredActive($now) as $enrolment) {
            if ($enrolment->id===null) { continue; }
            $this->repository->updateStatus($enrolment->shopId,$enrolment->id,Enrolment::STATUS_EXPIRED);
            $this->audit->log($enrolment->shopId,'system',null,'enrolment.expired','enrolment',$enrolment->id);
            $count++;
        }
        return $count;
    }
}
