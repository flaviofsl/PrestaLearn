<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class CourseRole {
    public const STUDENT = 'student';
    public const TEACHER = 'teacher';
    public const MANAGER = 'manager';
    public const ALL = [self::STUDENT, self::TEACHER, self::MANAGER];
    private function __construct() {}
    public static function assertValid(string $role): void {
        if (!in_array($role, self::ALL, true)) { throw new \InvalidArgumentException('Invalid LMS role.'); }
    }
}
