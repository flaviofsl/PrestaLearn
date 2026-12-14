<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class FeedbackResponse {
    /** @param array<string,mixed> $answers */
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public readonly array $answers,
    ) {}
}
