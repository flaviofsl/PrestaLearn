<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
final class ExternalIdentity {
    public const PROVIDERS = ['oauth2','ldap','shibboleth','lti'];
    public function __construct(
        public readonly int $shopId,
        public readonly int $customerId,
        public readonly string $provider,
        public readonly string $externalId,
        public readonly string $emailAtLink = '',
    ) {
        if (!in_array($provider, self::PROVIDERS, true)) { throw new \InvalidArgumentException('Unsupported external identity provider.'); }
        if ($shopId <= 0 || $customerId <= 0 || trim($externalId) === '') { throw new \InvalidArgumentException('Invalid external identity.'); }
    }
}
