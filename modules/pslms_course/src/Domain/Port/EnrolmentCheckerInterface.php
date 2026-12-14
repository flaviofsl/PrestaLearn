<?php
declare(strict_types=1);
namespace Pslms\Course\Domain\Port;
interface EnrolmentCheckerInterface {
    public function hasActiveEnrolment(int $shopId,int $courseId,int $customerId): bool;
    public function hasAnyEnrolment(int $shopId,int $courseId): bool;
    public function denyReason(int $shopId,int $courseId,int $customerId): ?string;
    public function hasTeacherOrManagerRole(int $shopId,int $courseId,int $customerId): bool;
}
