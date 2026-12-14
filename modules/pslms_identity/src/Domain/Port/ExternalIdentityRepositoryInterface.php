<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain\Port;
interface ExternalIdentityRepositoryInterface {
    public function findByProvider(int $shopId, string $provider, string $externalId): ?\Pslms\Identity\Domain\ExternalIdentity;
    public function save(\Pslms\Identity\Domain\ExternalIdentity $identity): void;
}
