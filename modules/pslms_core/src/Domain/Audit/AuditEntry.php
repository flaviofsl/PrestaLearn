<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Audit;
final class AuditEntry {
    /** @param array<string,mixed> $payload */
    public function __construct(
        public readonly int $shopId,
        public readonly string $actorType,
        public readonly ?int $actorId,
        public readonly string $action,
        public readonly string $entityType,
        public readonly ?int $entityId,
        public readonly array $payload = [],
    ) {}
}
