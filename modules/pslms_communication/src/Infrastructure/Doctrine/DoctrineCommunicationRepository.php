<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Communication\Domain\Notification;
use Pslms\Communication\Domain\NotificationTemplate;
use Pslms\Communication\Domain\Port\CommunicationRepositoryInterface;
final class DoctrineCommunicationRepository implements CommunicationRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveTemplate(NotificationTemplate $t): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_notification_template (id_shop,event_name,channel,subject,body,essential,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE subject=VALUES(subject),body=VALUES(body),essential=VALUES(essential),updated_at=VALUES(updated_at)',[$t->shopId,$t->eventName,$t->channel,$t->subject,$t->body,$t->essential?1:0,$now,$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findTemplate(int $shopId,string $eventName,string $channel): ?NotificationTemplate {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_notification_template WHERE id_shop=? AND event_name=? AND channel=?',[$shopId,$eventName,$channel]);
        return $row===false?null:$this->hydrateTemplate($row);
    }
    public function templates(int $shopId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_notification_template WHERE id_shop=? ORDER BY event_name,channel',[$shopId]);
        return array_map(fn(array $r):NotificationTemplate=>$this->hydrateTemplate($r),$rows);
    }
    public function enqueue(Notification $n): ?int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $affected=$this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_notification (id_shop,customer_id,event_name,channel,subject,body,dedupe_key,status,attempts,scheduled_at,payload_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',[$n->shopId,$n->customerId,$n->eventName,$n->channel,$n->subject,$n->body,$n->dedupeKey,$n->status,$n->attempts,$n->scheduledAt?->format('Y-m-d H:i:s'),json_encode($n->payload,JSON_THROW_ON_ERROR),$now,$now]);
        return $affected>0?(int)$this->connection->lastInsertId():null;
    }
    public function due(int $shopId,int $limit=100): array {
        $rows=$this->connection->fetchAllAssociative("SELECT * FROM "._DB_PREFIX_."pslms_notification WHERE id_shop=? AND status IN ('pending','failed') AND (scheduled_at IS NULL OR scheduled_at<=NOW()) ORDER BY created_at LIMIT ".max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):Notification=>$this->hydrateNotification($r),$rows);
    }
    public function markSent(int $shopId,int $notificationId): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_notification SET status='sent',attempts=attempts+1,sent_at=?,updated_at=? WHERE id_shop=? AND id_pslms_notification=?",[$now,$now,$shopId,$notificationId]);
    }
    public function markFailed(int $shopId,int $notificationId,string $error): void {
        $now=new \DateTimeImmutable('now');
        $retry=$now->modify('+15 minutes')->format('Y-m-d H:i:s');
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_notification SET status='failed',attempts=attempts+1,last_error=?,scheduled_at=?,updated_at=? WHERE id_shop=? AND id_pslms_notification=?",[$error,$retry,$now->format('Y-m-d H:i:s'),$shopId,$notificationId]);
    }
    public function markSkipped(int $shopId,int $notificationId,string $reason): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_notification SET status='skipped',attempts=attempts+1,last_error=?,updated_at=? WHERE id_shop=? AND id_pslms_notification=?",[$reason,$now,$shopId,$notificationId]);
    }
    public function recent(int $shopId,int $limit=100): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_notification WHERE id_shop=? ORDER BY created_at DESC LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):Notification=>$this->hydrateNotification($r),$rows);
    }
    public function preference(int $shopId,int $customerId,string $channel): bool {
        $value=$this->connection->fetchOne('SELECT enabled FROM '._DB_PREFIX_.'pslms_notification_preference WHERE id_shop=? AND customer_id=? AND channel=?',[$shopId,$customerId,$channel]);
        return $value===false?true:(bool)$value;
    }
    public function savePreference(int $shopId,int $customerId,string $channel,bool $enabled): void {
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_notification_preference (id_shop,customer_id,channel,enabled,updated_at) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE enabled=VALUES(enabled),updated_at=VALUES(updated_at)',[$shopId,$customerId,$channel,$enabled?1:0,(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
    }
    public function saveInternalMessage(int $shopId,int $customerId,string $subject,string $body): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_internal_message',['id_shop'=>$shopId,'customer_id'=>$customerId,'subject'=>$subject,'body'=>$body,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function internalMessages(int $shopId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_internal_message WHERE id_shop=? AND customer_id=? ORDER BY created_at DESC',[$shopId,$customerId]);
        return array_map(fn(array $r):array=>['id'=>(int)$r['id_pslms_internal_message'],'subject'=>(string)$r['subject'],'body'=>(string)$r['body'],'read_at'=>$r['read_at']!==null?(string)$r['read_at']:null,'created_at'=>(string)$r['created_at']],$rows);
    }
    public function markInternalRead(int $shopId,int $customerId,int $messageId): void {
        $this->connection->update(_DB_PREFIX_.'pslms_internal_message',['read_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'customer_id'=>$customerId,'id_pslms_internal_message'=>$messageId]);
    }
    public function customerContact(int $shopId,int $customerId): ?array {
        $row=$this->connection->fetchAssociative('SELECT email,firstname,lastname FROM '._DB_PREFIX_.'customer WHERE id_customer=?',[$customerId]);
        if ($row===false) { return null; }
        $phone='';
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."address'")!==false) {
            $phone=(string)($this->connection->fetchOne('SELECT phone_mobile FROM '._DB_PREFIX_.'address WHERE id_customer=? AND deleted=0 ORDER BY id_address DESC',[$customerId]) ?: '');
        }
        return ['email'=>(string)$row['email'],'name'=>trim((string)$row['firstname'].' '.(string)$row['lastname']),'phone'=>$phone];
    }
    private function hydrateTemplate(array $r): NotificationTemplate { return new NotificationTemplate((int)$r['id_shop'],(string)$r['event_name'],(string)$r['channel'],(string)$r['subject'],(string)$r['body'],(bool)$r['essential'],(int)$r['id_pslms_notification_template']); }
    private function hydrateNotification(array $r): Notification {
        $payload=json_decode((string)($r['payload_json']??'[]'),true);
        return new Notification((int)$r['id_shop'],(int)$r['customer_id'],(string)$r['event_name'],(string)$r['channel'],(string)$r['subject'],(string)$r['body'],(string)$r['dedupe_key'],(string)$r['status'],(int)$r['attempts'],!empty($r['scheduled_at'])?new \DateTimeImmutable((string)$r['scheduled_at']):null,is_array($payload)?$payload:[],(int)$r['id_pslms_notification']);
    }
}
