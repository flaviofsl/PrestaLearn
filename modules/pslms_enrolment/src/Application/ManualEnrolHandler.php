<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Application;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\EnrolmentService;
use Pslms\Enrolment\Domain\Port\CourseCatalogInterface;
final class ManualEnrolHandler {
    public function __construct(private readonly CourseCatalogInterface $catalog, private readonly EnrolmentService $enrolments) {}
    public function __invoke(int $shopId,int $courseId,int $customerId,?int $actorId): Enrolment {
        $course = $this->catalog->course($shopId,$courseId);
        if ($course === null) { throw new \DomainException('Course not found.'); }
        return $this->enrolments->enrol($shopId,$courseId,$customerId,'manual','manual',uniqid('manual-',true),$course->accessDays,null,null,null,'employee',$actorId);
    }
}
