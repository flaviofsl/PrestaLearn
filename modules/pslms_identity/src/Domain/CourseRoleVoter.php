<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class CourseRoleVoter {
    public function canViewCourse(CourseAccessContext $context): bool {
        return $this->denyReason($context) === null;
    }
    public function denyReason(CourseAccessContext $context): ?string {
        if ($context->customerId === null || $context->customerId <= 0) { return 'not_logged_in'; }
        foreach ($context->roles as $role) {
            if (!$role->appliesToCourse($context->courseId)) { continue; }
            if ($role->role === CourseRole::MANAGER || $role->role === CourseRole::TEACHER) { return null; }
        }
        if ($context->enrolmentStatus === null) { return 'not_enrolled'; }
        if ($context->enrolmentStatus !== 'active') { return 'enrolment_'.$context->enrolmentStatus; }
        $now = $context->now ?? new \DateTimeImmutable('now');
        if ($context->enrolmentEndsAt !== null && $now > $context->enrolmentEndsAt) { return 'enrolment_expired'; }
        return null;
    }
    public function canTeachCourse(CourseAccessContext $context): bool {
        if ($context->customerId === null) { return false; }
        foreach ($context->roles as $role) {
            if ($role->appliesToCourse($context->courseId) && in_array($role->role, [CourseRole::TEACHER, CourseRole::MANAGER], true)) { return true; }
        }
        return false;
    }
}
