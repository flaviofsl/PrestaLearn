<?php
declare(strict_types=1);
namespace Pslms\Course\Domain;
final class CourseSection {
    public function __construct(
        public readonly int $shopId,
        public readonly int $courseId,
        public string $title,
        public string $summary='',
        public int $position=0,
        public bool $visible=true,
        public ?\DateTimeImmutable $availableFrom=null,
        public readonly ?int $id=null,
    ) {
        if ($shopId<=0||$courseId<=0||trim($title)==='') { throw new \InvalidArgumentException('Invalid course section.'); }
    }
}
