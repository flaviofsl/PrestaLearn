<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class ChoiceResponse {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public int $optionIndex,
    ) { if ($optionIndex<0) { throw new \InvalidArgumentException('Invalid choice option.'); } }
}
