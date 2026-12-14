<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain\Port;
interface RoleRepositoryInterface {
    public function save(\Pslms\Identity\Domain\RoleAssignment $assignment): int;
    public function delete(int $shopId, int $id): void;
    /** @return \Pslms\Identity\Domain\RoleAssignment[] */ public function listForCustomer(int $shopId, int $customerId): array;
    /** @return \Pslms\Identity\Domain\RoleAssignment[] */ public function listByShop(int $shopId, int $limit = 200): array;
}
