<?php
declare(strict_types=1);
namespace Pslms\Core\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Core\Domain\Audit\AuditEntry;
use Pslms\Core\Domain\Clock\ClockInterface;
use Pslms\Core\Domain\Port\AuditLoggerInterface;
final class DoctrineAuditLogger implements AuditLoggerInterface {
    public function __construct(private readonly Connection $connection, private readonly ClockInterface $clock) {}
    public function log(AuditEntry $entry): void {
        $this->connection->insert(_DB_PREFIX_.'pslms_audit_log', [
            'id_shop' => $entry->shopId,
            'actor_type' => $entry->actorType,
            'actor_id' => $entry->actorId,
            'action' => $entry->action,
            'entity_type' => $entry->entityType,
            'entity_id' => $entry->entityId,
            'payload_json' => json_encode($entry->payload, JSON_THROW_ON_ERROR),
            'created_at' => $this->clock->now()->format('Y-m-d H:i:s'),
        ]);
    }
}
