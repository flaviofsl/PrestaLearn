<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class RoleAssignment {
    /** courseId 0 significa papel global. */
    public function __construct(
        public readonly int $shopId,
        public readonly int $customerId,
        public readonly string $role,
        public readonly int $courseId = 0,
        public readonly ?int $grantedBy = null,
        public readonly ?int $id = null,
    ) {
        CourseRole::assertValid($role);
        if ($shopId <= 0 || $customerId <= 0 || $courseId < 0) { throw new \InvalidArgumentException('Invalid role assignment.'); }
    }
    public function isGlobal(): bool { return $this->courseId === 0; }
    public function appliesToCourse(int $courseId): bool { return $this->isGlobal() || $this->courseId === $courseId; }
}
