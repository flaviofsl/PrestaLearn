<?php
declare(strict_types=1);
namespace Pslms\Identity\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Identity\Domain\CourseAccessContext;
use Pslms\Identity\Domain\CourseRole;
use Pslms\Identity\Domain\CourseRoleVoter;
use Pslms\Identity\Domain\RoleAssignment;
final class CourseRoleVoterTest extends TestCase {
    public function testTeacherAndManagerCanViewWithoutEnrolment(): void {
        $voter = new CourseRoleVoter();
        self::assertTrue($voter->canViewCourse(new CourseAccessContext(10, 5, [new RoleAssignment(1,10,CourseRole::TEACHER,5)])));
        self::assertTrue($voter->canViewCourse(new CourseAccessContext(10, 5, [new RoleAssignment(1,10,CourseRole::MANAGER,0)])));
    }
    public function testStudentNeedsActiveEnrolmentInsideDeadline(): void {
        $voter = new CourseRoleVoter();
        self::assertFalse($voter->canViewCourse(new CourseAccessContext(10, 5, [], null)));
        self::assertTrue($voter->canViewCourse(new CourseAccessContext(10, 5, [], 'active', new \DateTimeImmutable('2026-12-31'), new \DateTimeImmutable('2026-12-14'))));
        self::assertSame('enrolment_expired', $voter->denyReason(new CourseAccessContext(10, 5, [], 'active', new \DateTimeImmutable('2026-01-01'), new \DateTimeImmutable('2026-12-14'))));
        self::assertSame('enrolment_suspended', $voter->denyReason(new CourseAccessContext(10, 5, [], 'suspended')));
    }
    public function testOtherCourseRoleDoesNotLeak(): void {
        $voter = new CourseRoleVoter();
        self::assertFalse($voter->canViewCourse(new CourseAccessContext(10, 5, [new RoleAssignment(1,10,CourseRole::TEACHER,99)])));
    }
}
