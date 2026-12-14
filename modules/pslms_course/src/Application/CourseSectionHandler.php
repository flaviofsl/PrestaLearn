<?php
declare(strict_types=1);
namespace Pslms\Course\Application;
use Pslms\Course\Domain\CourseSection;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
/** CreateCourseSectionCommand e ReorderCourseSectionsCommand. */
final class CourseSectionHandler {
    public function __construct(private readonly CourseRepositoryInterface $courses) {}
    public function create(CourseSection $section): int {
        if ($this->courses->findById($section->shopId,$section->courseId)===null) { throw new \DomainException('Course not found.'); }
        return $this->courses->saveSection($section);
    }
    /** @param int[] $orderedSectionIds */
    public function reorder(int $shopId,int $courseId,array $orderedSectionIds): void {
        $existing=array_map(static fn(CourseSection $s):?int=>$s->id,$this->courses->sections($shopId,$courseId));
        $given=array_values(array_map('intval',$orderedSectionIds));
        sort($existing); $sorted=$given; sort($sorted);
        if ($existing!==$sorted) { throw new \DomainException('Reorder must list every section of the course exactly once.'); }
        $this->courses->reorderSections($shopId,$courseId,$given);
    }
}
