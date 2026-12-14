<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\Port\CohortRepositoryInterface;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
final class SelfEnrolHandler {
    public function __construct(
        private readonly CourseCatalogInterface $catalog,
        private readonly CohortRepositoryInterface $cohorts,
        private readonly EnrolmentService $enrolments,
    ) {}
    public function __invoke(int $shopId,int $courseId,int $customerId,string $key): Enrolment {
        $course = $this->catalog->course($shopId,$courseId);
        if ($course === null || !$course->visible) { throw new \DomainException('Course is not available for self enrolment.'); }
        if (trim($key) !== '' && !$this->cohorts->consumeEnrolmentKey($shopId,$courseId,$key,new \DateTimeImmutable('now'))) {
            throw new \DomainException('Enrolment key is invalid, expired or exhausted.');
        }
        return $this->enrolments->enrol($shopId,$courseId,$customerId,'self','self',(string)$courseId,$course->accessDays,null,null,null,'customer',$customerId);
    }
}
