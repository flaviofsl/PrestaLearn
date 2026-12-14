<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Permission;
final class LmsPermission {
    public const COURSE_VIEW = 'COURSE_VIEW';
    public const COURSE_MANAGE = 'COURSE_MANAGE';
    public const ENROLMENT_MANAGE = 'ENROLMENT_MANAGE';
    public const IDENTITY_MANAGE = 'IDENTITY_MANAGE';
    private function __construct() {}
}
