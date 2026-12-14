<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class DataEntry {
    /** @param array<string,mixed> $values */
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public readonly array $values, public bool $approved=true, public readonly ?int $id=null,
    ) {}
}
