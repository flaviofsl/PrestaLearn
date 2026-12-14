<?php
declare(strict_types=1);
namespace Pslms\Course\Application;
use Pslms\Course\Domain\CourseService;
final class LinkCourseToProductHandler {
    public function __construct(private readonly CourseService $service) {}
    public function __invoke(int $shopId,int $courseId,int $productId,int $productAttributeId,?int $actorId): void {
        $this->service->linkProduct($shopId,$courseId,$productId,$productAttributeId,$actorId);
    }
}
