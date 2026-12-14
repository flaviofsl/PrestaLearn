<?php
declare(strict_types=1);
namespace Pslms\Course\Application;
use Pslms\Course\Domain\Course;
use Pslms\Course\Domain\CourseService;
final class CreateCourseHandler {
    public function __construct(private readonly CourseService $service) {}
    public function __invoke(Course $course,?int $actorId): Course { return $this->service->create($course,$actorId); }
}
