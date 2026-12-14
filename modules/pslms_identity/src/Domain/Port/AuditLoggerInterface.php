<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain\Port;
interface AuditLoggerInterface {
    public function log(int $shopId, string $actorType, ?int $actorId, string $action, string $entityType, ?int $entityId, array $payload = []): void;
}
