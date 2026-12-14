<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class WorkshopAssessment {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $submissionId,
        public readonly int $reviewerId, public float $grade, public string $feedback='', public readonly ?int $id=null,
    ) { if ($grade<0) { throw new \InvalidArgumentException('Grade cannot be negative.'); } }
}
