<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Permission;
/** Nega por padrao. Modulos especificos combinam papel, matricula e prazo. */
final class BasePermissionVoter {
    public function can(string $permission, PermissionContext $context): bool {
        if ($context->hasPermission($permission)) { return true; }
        if ($permission === LmsPermission::COURSE_VIEW && $context->hasActiveEnrolment) { return true; }
        if ($permission === LmsPermission::COURSE_VIEW && ($context->hasRole('teacher') || $context->hasRole('manager'))) { return true; }
        return false;
    }
}
