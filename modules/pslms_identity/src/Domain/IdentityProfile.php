<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class IdentityProfile {
    public function __construct(
        public readonly int $shopId,
        public readonly int $customerId,
        public string $displayName,
        public string $bio = '',
        public string $timezone = 'America/Sao_Paulo',
        public string $locale = 'pt-BR',
    ) {
        if ($shopId <= 0 || $customerId <= 0) { throw new \InvalidArgumentException('Shop and customer are required.'); }
        if (trim($displayName) === '') { throw new \InvalidArgumentException('Display name is required.'); }
    }
}
