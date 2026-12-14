<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
final class GradeItem {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $categoryId,
        public readonly ?int $activityId, public string $sourceType, public string $title,
        public float $maxGrade=100.0, public float $weight=1.0, public bool $visible=true,
        public readonly ?int $id=null,
    ) {
        if (!in_array($sourceType,['assign','workshop','quiz','manual'],true)) { throw new \InvalidArgumentException('Invalid grade source type.'); }
        if (trim($title)===''||$maxGrade<=0||$weight<0) { throw new \InvalidArgumentException('Invalid grade item.'); }
    }
}
