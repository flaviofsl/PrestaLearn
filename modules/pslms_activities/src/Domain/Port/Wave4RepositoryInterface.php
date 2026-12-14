<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain\Port;
use Pslms\Activities\Domain\ExternalTracking;
interface Wave4RepositoryInterface {
    public function saveTracking(ExternalTracking $tracking): void;
    public function findTracking(int $shopId,int $activityId,int $customerId): ?ExternalTracking;
}
