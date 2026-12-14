<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
final class GradeCategory {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public string $title,
        public string $aggregation='weighted_mean', public float $weight=1.0, public int $position=0,
        public readonly ?int $id=null,
    ) {
        if (trim($title)==='') { throw new \InvalidArgumentException('Category title is required.'); }
        if (!in_array($aggregation,['mean','weighted_mean','sum'],true)) { throw new \InvalidArgumentException('Invalid aggregation.'); }
        if ($weight<0) { throw new \InvalidArgumentException('Weight cannot be negative.'); }
    }
}
