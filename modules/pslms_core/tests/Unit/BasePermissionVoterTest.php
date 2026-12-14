<?php
declare(strict_types=1);
namespace Pslms\Core\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Core\Domain\Permission\BasePermissionVoter;
use Pslms\Core\Domain\Permission\LmsPermission;
use Pslms\Core\Domain\Permission\PermissionContext;
final class BasePermissionVoterTest extends TestCase {
    public function testDenyByDefaultAndAllowEnrolled(): void {
        $voter = new BasePermissionVoter();
        self::assertFalse($voter->can(LmsPermission::COURSE_VIEW, new PermissionContext(10)));
        self::assertTrue($voter->can(LmsPermission::COURSE_VIEW, new PermissionContext(10, [], [], true)));
        self::assertFalse($voter->can(LmsPermission::COURSE_MANAGE, new PermissionContext(10, ['teacher'])));
    }
}
