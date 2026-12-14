<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
final class ApiToken {
    /** @param string[] $scopes */
    public function __construct(
        public readonly int $shopId, public string $name, public string $tokenHash,
        public array $scopes, public int $rateLimitPerMinute=120, public string $allowedIps='',
        public ?string $lastUsedAt=null, public ?string $revokedAt=null, public readonly ?int $id=null,
    ) {
        if (trim($name)==='') { throw new \InvalidArgumentException('Token name is required.'); }
        if ($rateLimitPerMinute<=0) { throw new \InvalidArgumentException('Invalid rate limit.'); }
    }
    public function hasScope(string $scope): bool { return in_array($scope,$this->scopes,true); }
    public function isRevoked(): bool { return $this->revokedAt!==null; }
}
