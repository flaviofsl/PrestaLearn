<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\ExternalTracking;
use Pslms\Activities\Domain\Port\Wave4RepositoryInterface;
final class DoctrineWave4Repository implements Wave4RepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveTracking(ExternalTracking $t): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_external_tracking (id_shop,activity_id,course_id,customer_id,provider,status,score,max_score,suspend_data,last_event_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE provider=VALUES(provider),status=VALUES(status),score=VALUES(score),max_score=VALUES(max_score),suspend_data=VALUES(suspend_data),last_event_json=VALUES(last_event_json),updated_at=VALUES(updated_at)',[$t->shopId,$t->activityId,$t->courseId,$t->customerId,$t->provider,$t->status,$t->score,$t->maxScore,$t->suspendData,json_encode($t->lastEvent,JSON_THROW_ON_ERROR),$now,$now]);
    }
    public function findTracking(int $shopId,int $activityId,int $customerId): ?ExternalTracking {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_external_tracking'")===false) { return null; }
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_external_tracking WHERE id_shop=? AND activity_id=? AND customer_id=?',[$shopId,$activityId,$customerId]);
        if ($row===false) { return null; }
        $event=json_decode((string)($row['last_event_json']??'[]'),true);
        return new ExternalTracking((int)$row['id_shop'],(int)$row['activity_id'],(int)$row['course_id'],(int)$row['customer_id'],(string)$row['provider'],(string)$row['status'],isset($row['score'])?(float)$row['score']:null,isset($row['max_score'])?(float)$row['max_score']:null,(string)($row['suspend_data']??''),is_array($event)?$event:[],(int)$row['id_pslms_external_tracking']);
    }
}
