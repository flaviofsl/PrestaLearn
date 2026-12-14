<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain\Port;
interface AccessCheckerInterface {
    public function denyReason(int $shopId,int $courseId,int $customerId): ?string;
    public function canReview(int $shopId,int $courseId,int $customerId): bool;
}
