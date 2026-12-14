<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
final class Grade {
    public function __construct(
        public readonly int $shopId, public readonly int $itemId, public readonly int $courseId,
        public readonly int $customerId, public float $grade, public string $feedback='',
        public string $source='manual', public bool $overridden=false, public readonly ?int $id=null,
    ) { if ($grade<0) { throw new \InvalidArgumentException('Grade cannot be negative.'); } }
    public function percent(GradeItem $item): float { return $item->maxGrade>0 ? ($this->grade/$item->maxGrade)*100 : 0.0; }
}
