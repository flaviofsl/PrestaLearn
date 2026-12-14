<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\Port\AuditLoggerInterface;
final class DoctrineAuditLogger implements AuditLoggerInterface {
    public function __construct(private readonly Connection $connection) {}
    public function log(int $shopId,string $actorType,?int $actorId,string $action,string $entityType,?int $entityId,array $payload=[]): void {
        $this->connection->insert(_DB_PREFIX_.'pslms_audit_log',['id_shop'=>$shopId,'actor_type'=>$actorType,'actor_id'=>$actorId,'action'=>$action,'entity_type'=>$entityType,'entity_id'=>$entityId,'payload_json'=>json_encode($payload,JSON_THROW_ON_ERROR),'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
    }
}
