<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain\Port;
interface ProfileRepositoryInterface {
    public function find(int $shopId, int $customerId): ?\Pslms\Identity\Domain\IdentityProfile;
    public function save(\Pslms\Identity\Domain\IdentityProfile $profile): void;
    /** @return \Pslms\Identity\Domain\IdentityProfile[] */ public function listByShop(int $shopId, int $limit = 100): array;
}
