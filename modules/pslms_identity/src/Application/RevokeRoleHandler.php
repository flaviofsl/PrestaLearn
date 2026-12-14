<?php
declare(strict_types=1);
namespace Pslms\Identity\Application;
use Pslms\Identity\Domain\Port\AuditLoggerInterface;
use Pslms\Identity\Domain\Port\RoleRepositoryInterface;
final class RevokeRoleHandler {
    public function __construct(private readonly RoleRepositoryInterface $roles, private readonly AuditLoggerInterface $audit) {}
    public function __invoke(int $shopId, int $roleAssignmentId, ?int $actorId): void {
        $this->roles->delete($shopId, $roleAssignmentId);
        $this->audit->log($shopId, 'employee', $actorId, 'identity.role_revoked', 'role_assignment', $roleAssignmentId);
    }
}
