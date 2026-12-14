<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class CourseAccessContext {
    /** @param RoleAssignment[] $roles */
    public function __construct(
        public readonly ?int $customerId,
        public readonly int $courseId,
        public readonly array $roles = [],
        public readonly ?string $enrolmentStatus = null,
        public readonly ?\DateTimeImmutable $enrolmentEndsAt = null,
        public readonly ?\DateTimeImmutable $now = null,
    ) {}
}
