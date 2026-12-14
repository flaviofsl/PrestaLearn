<?php
declare(strict_types=1);
namespace Pslms\Api\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Api\Domain\Port\WebhookRepositoryInterface;
use Pslms\Api\Domain\WebhookDelivery;
use Pslms\Api\Domain\WebhookEndpoint;
final class DoctrineWebhookRepository implements WebhookRepositoryInterface {
    private const EVENT_MAP=[
        'StudentEnrolled'=>'student.enrolled',
        'CourseCompleted'=>'course.completed',
        'CertificateIssued'=>'certificate.issued',
    ];
    public function __construct(private readonly Connection $connection) {}
    public function saveEndpoint(WebhookEndpoint $e): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_webhook_endpoint',['id_shop'=>$e->shopId,'name'=>$e->name,'url'=>$e->url,'events_json'=>json_encode($e->events,JSON_THROW_ON_ERROR),'secret_ciphertext'=>$e->secretCiphertext,'active'=>$e->active?1:0,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function endpoints(int $shopId,bool $onlyActive=false): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_webhook_endpoint WHERE id_shop=?'.($onlyActive?' AND active=1':'').' ORDER BY created_at DESC',[$shopId]);
        return array_map(fn(array $r):WebhookEndpoint=>$this->hydrateEndpoint($r),$rows);
    }
    public function findEndpoint(int $shopId,int $endpointId): ?WebhookEndpoint {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_webhook_endpoint WHERE id_shop=? AND id_pslms_webhook_endpoint=?',[$shopId,$endpointId]);
        return $row===false?null:$this->hydrateEndpoint($row);
    }
    public function deactivateEndpoint(int $shopId,int $endpointId): void {
        $this->connection->update(_DB_PREFIX_.'pslms_webhook_endpoint',['active'=>0,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_webhook_endpoint'=>$endpointId]);
    }
    public function enqueueFromOutbox(int $shopId,int $limit=100): int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_outbox_event'")===false) { return 0; }
        $endpoints=$this->endpoints($shopId,true);
        if ($endpoints===[]) { return 0; }
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_outbox_event WHERE id_shop=? ORDER BY occurred_at DESC LIMIT '.max(1,min(1000,$limit*5)),[$shopId]);
        $queued=0; $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        foreach ($rows as $row) {
            $event=self::EVENT_MAP[(string)$row['event_name']]??null;
            if ($event===null) { continue; }
            $payload=json_decode((string)$row['payload_json'],true);
            foreach ($endpoints as $endpoint) {
                if (!$endpoint->subscribesTo($event)) { continue; }
                $affected=$this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_webhook_delivery (id_shop,endpoint_id,outbox_event_id,event_name,payload_json,status,attempts,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?)',
                    [$shopId,$endpoint->id,(int)$row['id_pslms_outbox_event'],$event,json_encode(is_array($payload)?$payload:[],JSON_THROW_ON_ERROR),'pending',0,$now,$now]);
                $queued+=$affected;
                if ($queued>=$limit) { return $queued; }
            }
        }
        return $queued;
    }
    public function enqueueManual(WebhookEndpoint $endpoint,string $eventName,array $payload): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_webhook_delivery',['id_shop'=>$endpoint->shopId,'endpoint_id'=>$endpoint->id,'outbox_event_id'=>null,'event_name'=>$eventName,'payload_json'=>json_encode($payload,JSON_THROW_ON_ERROR),'status'=>'pending','attempts'=>0,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function dueDeliveries(int $shopId,int $limit=100): array {
        $rows=$this->connection->fetchAllAssociative("SELECT * FROM "._DB_PREFIX_."pslms_webhook_delivery WHERE id_shop=? AND status IN ('pending','retry') AND (next_retry_at IS NULL OR next_retry_at<=NOW()) ORDER BY created_at LIMIT ".max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):WebhookDelivery=>$this->hydrateDelivery($r),$rows);
    }
    public function markDelivered(int $shopId,int $deliveryId,int $httpStatus): void {
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_webhook_delivery SET status='delivered',attempts=attempts+1,last_status=?,last_error=NULL,next_retry_at=NULL,updated_at=NOW() WHERE id_shop=? AND id_pslms_webhook_delivery=?",[$httpStatus,$shopId,$deliveryId]);
    }
    public function markRetry(int $shopId,int $deliveryId,?int $httpStatus,string $error,int $delayMinutes): void {
        $retry=(new \DateTimeImmutable())->modify('+'.$delayMinutes.' minutes')->format('Y-m-d H:i:s');
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_webhook_delivery SET status='retry',attempts=attempts+1,last_status=?,last_error=?,next_retry_at=?,updated_at=NOW() WHERE id_shop=? AND id_pslms_webhook_delivery=?",[$httpStatus,$error,$retry,$shopId,$deliveryId]);
    }
    public function markFailed(int $shopId,int $deliveryId,?int $httpStatus,string $error): void {
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_webhook_delivery SET status='failed',attempts=attempts+1,last_status=?,last_error=?,next_retry_at=NULL,updated_at=NOW() WHERE id_shop=? AND id_pslms_webhook_delivery=?",[$httpStatus,$error,$shopId,$deliveryId]);
    }
    public function recentDeliveries(int $shopId,int $limit=100): array {
        return $this->connection->fetchAllAssociative('SELECT id_pslms_webhook_delivery,endpoint_id,event_name,status,attempts,last_status,last_error,next_retry_at,created_at,updated_at FROM '._DB_PREFIX_.'pslms_webhook_delivery WHERE id_shop=? ORDER BY created_at DESC LIMIT '.max(1,min(1000,$limit)),[$shopId]);
    }
    private function hydrateEndpoint(array $r): WebhookEndpoint {
        $events=json_decode((string)$r['events_json'],true);
        return new WebhookEndpoint((int)$r['id_shop'],(string)$r['name'],(string)$r['url'],is_array($events)?$events:[],(string)$r['secret_ciphertext'],(bool)$r['active'],(int)$r['id_pslms_webhook_endpoint']);
    }
    private function hydrateDelivery(array $r): WebhookDelivery {
        $payload=json_decode((string)$r['payload_json'],true);
        return new WebhookDelivery((int)$r['id_shop'],(int)$r['endpoint_id'],$r['outbox_event_id']!==null?(int)$r['outbox_event_id']:null,(string)$r['event_name'],is_array($payload)?$payload:[],(string)$r['status'],(int)$r['attempts'],(int)$r['id_pslms_webhook_delivery']);
    }
}
