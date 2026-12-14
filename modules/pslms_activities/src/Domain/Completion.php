<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class Completion {
    public function __construct(
        public readonly int $shopId,
        public readonly int $activityId,
        public readonly int $courseId,
        public readonly int $customerId,
        public string $status='in_progress',
        public ?\DateTimeImmutable $completedAt=null,
    ) {
        if (!in_array($status,['in_progress','completed'],true)) { throw new \InvalidArgumentException('Invalid completion status.'); }
    }
    public function isCompleted(): bool { return $this->status==='completed'; }
}
