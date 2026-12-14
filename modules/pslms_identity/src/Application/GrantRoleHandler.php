<?php
declare(strict_types=1);
namespace Pslms\Identity\Application;
use Pslms\Identity\Domain\Port\AuditLoggerInterface;
use Pslms\Identity\Domain\Port\RoleRepositoryInterface;
use Pslms\Identity\Domain\RoleAssignment;
final class GrantRoleHandler {
    public function __construct(private readonly RoleRepositoryInterface $roles, private readonly AuditLoggerInterface $audit) {}
    public function __invoke(RoleAssignment $assignment, ?int $actorId): int {
        $id = $this->roles->save($assignment);
        $this->audit->log($assignment->shopId, 'employee', $actorId, 'identity.role_granted', 'customer', $assignment->customerId, ['role'=>$assignment->role,'course_id'=>$assignment->courseId,'role_assignment_id'=>$id]);
        return $id;
    }
}
