<?php
declare(strict_types=1);
namespace Pslms\Course\Application;
use Pslms\Course\Domain\Port\AuditLoggerInterface;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
/** SetCourseVisibilityCommand e arquivamento: nunca exclui curso. */
final class SetCourseVisibilityHandler {
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly AuditLoggerInterface $audit,
    ) {}
    public function setVisible(int $shopId,int $courseId,bool $visible,?int $actorId=null): void {
        $course=$this->mustFind($shopId,$courseId);
        if ($visible && $course->isArchived()) { throw new \DomainException('Archived course cannot become visible.'); }
        $course->visible=$visible;
        $this->courses->update($course);
        $this->audit->log($shopId,'employee',$actorId,'course.visibility','course',$courseId,['visible'=>$visible]);
    }
    public function archive(int $shopId,int $courseId,?int $actorId=null,?\DateTimeImmutable $now=null): void {
        $course=$this->mustFind($shopId,$courseId);
        $course->archive($now??new \DateTimeImmutable('now'));
        $this->courses->update($course);
        $this->audit->log($shopId,'employee',$actorId,'course.archived','course',$courseId,[
            'active_enrolments'=>$this->courses->countActiveEnrolments($shopId,$courseId),
        ]);
    }
    private function mustFind(int $shopId,int $courseId): \Pslms\Course\Domain\Course {
        $course=$this->courses->findById($shopId,$courseId);
        if ($course===null) { throw new \DomainException('Course not found.'); }
        return $course;
    }
}
