<?php
declare(strict_types=1);
namespace Pslms\Core\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Core\Domain\Event\OutboxEvent;
use Pslms\Core\Domain\Port\DomainEventRecorderInterface;
final class DoctrineDomainEventRecorder implements DomainEventRecorderInterface {
    public function __construct(private readonly Connection $connection) {}
    public function record(OutboxEvent $event): void {
        $this->connection->insert(_DB_PREFIX_.'pslms_outbox_event', [
            'id_shop' => $event->shopId,
            'event_name' => $event->name,
            'payload_json' => json_encode($event->payload, JSON_THROW_ON_ERROR),
            'occurred_at' => $event->occurredAt->format('Y-m-d H:i:s'),
            'processed_at' => null,
        ]);
    }
}
