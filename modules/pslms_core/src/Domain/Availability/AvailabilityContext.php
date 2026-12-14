<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Availability;
final class AvailabilityContext {
    /** @param array<string,mixed> $profile */
    public function __construct(
        public readonly \DateTimeImmutable $now,
        public readonly array $profile = [],
        public readonly array $completedActivityIds = [],
        public readonly array $gradesByActivityId = [],
        public readonly array $groupIds = [],
        public readonly array $groupings = [],
    ) {}
}
