<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
final class CourseSummary {
    public function __construct(
        public readonly int $shopId,
        public readonly int $courseId,
        public readonly string $title,
        public readonly string $slug,
        public readonly bool $visible,
        public readonly ?int $accessDays,
    ) {}
}
