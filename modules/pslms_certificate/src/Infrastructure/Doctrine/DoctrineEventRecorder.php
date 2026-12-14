<?php
declare(strict_types=1);
namespace Pslms\Certificate\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Certificate\Domain\Port\EventRecorderInterface;
final class DoctrineEventRecorder implements EventRecorderInterface {
    public function __construct(private readonly Connection $connection) {}
    public function record(int $shopId,string $name,array $payload): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_outbox_event',['id_shop'=>$shopId,'event_name'=>$name,'payload_json'=>json_encode($payload,JSON_THROW_ON_ERROR),'occurred_at'=>$now,'processed_at'=>null]);
    }
}
