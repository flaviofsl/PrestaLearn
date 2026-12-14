<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Permission;
final class PermissionContext {
    /** @param string[] $roles @param string[] $permissions */
    public function __construct(
        public readonly ?int $customerId,
        public readonly array $roles = [],
        public readonly array $permissions = [],
        public readonly bool $hasActiveEnrolment = false,
    ) {}
    public function hasRole(string $role): bool { return in_array($role, $this->roles, true); }
    public function hasPermission(string $permission): bool { return in_array($permission, $this->permissions, true); }
}
