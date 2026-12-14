<?php
declare(strict_types=1);
namespace Pslms\Api\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Api\Domain\ApiToken;
use Pslms\Api\Domain\Port\ApiRepositoryInterface;
final class DoctrineApiRepository implements ApiRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveToken(ApiToken $t): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_api_token',['id_shop'=>$t->shopId,'name'=>$t->name,'token_hash'=>$t->tokenHash,'scopes_json'=>json_encode($t->scopes,JSON_THROW_ON_ERROR),'rate_limit_per_minute'=>$t->rateLimitPerMinute,'allowed_ips'=>$t->allowedIps,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findTokenByHash(string $hash): ?ApiToken {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_api_token WHERE token_hash=?',[$hash]);
        return $row===false?null:$this->hydrateToken($row);
    }
    public function tokens(int $shopId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_api_token WHERE id_shop=? ORDER BY created_at DESC',[$shopId]);
        return array_map(fn(array $r):ApiToken=>$this->hydrateToken($r),$rows);
    }
    public function revokeToken(int $shopId,int $tokenId): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->update(_DB_PREFIX_.'pslms_api_token',['revoked_at'=>$now,'updated_at'=>$now],['id_shop'=>$shopId,'id_pslms_api_token'=>$tokenId]);
    }
    public function touchToken(int $tokenId): void {
        $this->connection->update(_DB_PREFIX_.'pslms_api_token',['last_used_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_pslms_api_token'=>$tokenId]);
    }
    public function recentRequestCount(int $tokenId,int $seconds=60): int {
        return (int)$this->connection->fetchOne('SELECT COUNT(*) FROM '._DB_PREFIX_.'pslms_api_request_log WHERE token_id=? AND created_at>=DATE_SUB(NOW(),INTERVAL ? SECOND)',[$tokenId,$seconds]);
    }
    public function logRequest(int $shopId,?int $tokenId,string $method,string $route,int $status,int $durationMs): void {
        $this->connection->insert(_DB_PREFIX_.'pslms_api_request_log',['id_shop'=>$shopId,'token_id'=>$tokenId,'method'=>$method,'route'=>$route,'status'=>$status,'duration_ms'=>$durationMs,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
    }
    public function courses(int $shopId,int $page,int $perPage): array {
        if (!$this->tableExists('pslms_course')) { return []; }
        $offset=($page-1)*$perPage;
        return $this->rows("SELECT id_pslms_course AS id,code,title,slug,summary,format,visible,start_at,end_at,workload_minutes,access_days,created_at,updated_at FROM "._DB_PREFIX_."pslms_course WHERE id_shop=? AND visible=1 ORDER BY title LIMIT {$perPage} OFFSET {$offset}",[$shopId]);
    }
    public function coursesTotal(int $shopId): int {
        if (!$this->tableExists('pslms_course')) { return 0; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."pslms_course WHERE id_shop=? AND visible=1",[$shopId]);
    }
    public function course(int $shopId,int $courseId): ?array {
        if (!$this->tableExists('pslms_course')) { return null; }
        $row=$this->connection->fetchAssociative('SELECT id_pslms_course AS id,code,title,slug,summary,format,visible,start_at,end_at,workload_minutes,access_days,created_at,updated_at FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND id_pslms_course=?',[$shopId,$courseId]);
        if ($row===false) { return null; }
        $row['sections']=$this->tableExists('pslms_course_section')?$this->rows('SELECT id_pslms_course_section AS id,title,position,visible FROM '._DB_PREFIX_.'pslms_course_section WHERE id_shop=? AND course_id=? ORDER BY position',[$shopId,$courseId]):[];
        $row['products']=$this->tableExists('pslms_course_product')?$this->rows('SELECT product_id,product_attribute_id FROM '._DB_PREFIX_.'pslms_course_product WHERE id_shop=? AND course_id=?',[$shopId,$courseId]):[];
        return $row;
    }
    public function courseActivities(int $shopId,int $courseId): array {
        if (!$this->tableExists('pslms_activity')) { return []; }
        return $this->rows('SELECT id_pslms_activity AS id,section_id,title,type,position,visible,completion_mode FROM '._DB_PREFIX_.'pslms_activity WHERE id_shop=? AND course_id=? AND visible=1 ORDER BY position,id_pslms_activity',[$shopId,$courseId]);
    }
    public function student(int $shopId,int $customerId): ?array {
        $row=$this->connection->fetchAssociative('SELECT id_customer AS id,firstname,lastname,email FROM '._DB_PREFIX_.'customer WHERE id_customer=?',[$customerId]);
        if ($row===false) { return null; }
        $row['profile']=$this->tableExists('pslms_identity_profile')?($this->connection->fetchAssociative('SELECT display_name,bio,timezone,locale FROM '._DB_PREFIX_.'pslms_identity_profile WHERE id_shop=? AND customer_id=?',[$shopId,$customerId])?:null):null;
        $row['roles']=$this->tableExists('pslms_identity_role')?$this->rows('SELECT course_id,role FROM '._DB_PREFIX_.'pslms_identity_role WHERE id_shop=? AND customer_id=?',[$shopId,$customerId]):[];
        return $row;
    }
    public function enrolments(int $shopId,?int $courseId,?int $customerId,int $page,int $perPage): array {
        if (!$this->tableExists('pslms_enrolment')) { return []; }
        $where='id_shop=?'; $params=[$shopId];
        if ($courseId!==null) { $where.=' AND course_id=?'; $params[]=$courseId; }
        if ($customerId!==null) { $where.=' AND customer_id=?'; $params[]=$customerId; }
        $offset=($page-1)*$perPage;
        return $this->rows("SELECT id_pslms_enrolment AS id,course_id,customer_id,method,status,starts_at,ends_at,created_at,updated_at FROM "._DB_PREFIX_."pslms_enrolment WHERE {$where} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}",$params);
    }
    public function studentProgress(int $shopId,int $customerId): array {
        if (!$this->tableExists('pslms_activity_completion')) { return []; }
        return $this->rows('SELECT course_id,activity_id,status,completed_at,updated_at FROM '._DB_PREFIX_.'pslms_activity_completion WHERE id_shop=? AND customer_id=? ORDER BY course_id,activity_id',[$shopId,$customerId]);
    }
    public function studentGrades(int $shopId,int $customerId): array {
        if (!$this->tableExists('pslms_grade_grade')) { return []; }
        return $this->rows('SELECT g.course_id,g.item_id AS grade_item_id,g.grade,i.max_grade,g.feedback,g.overridden,g.updated_at FROM '._DB_PREFIX_.'pslms_grade_grade g LEFT JOIN '._DB_PREFIX_.'pslms_grade_item i ON i.id_pslms_grade_item=g.item_id AND i.id_shop=g.id_shop WHERE g. id_shop=? AND customer_id=? ORDER BY course_id,grade_item_id',[$shopId,$customerId]);
    }
    public function courseMediaProgress(int $shopId,int $courseId): array {
        if (!$this->tableExists('pslms_media_progress')) { return []; }
        return $this->rows('SELECT media_id,customer_id,percent,completed,position_seconds,duration_seconds,updated_at FROM '._DB_PREFIX_.'pslms_media_progress WHERE id_shop=? AND course_id=? ORDER BY media_id,customer_id',[$shopId,$courseId]);
    }
    public function summary(int $shopId): array {
        return [
            'courses_visible'=>$this->countWhere('pslms_course',$shopId,'visible=1'),
            'enrolments_active'=>$this->countWhere('pslms_enrolment',$shopId,"status='active'"),
            'activities_completed'=>$this->countWhere('pslms_activity_completion',$shopId,"status='completed'"),
            'media_completed'=>$this->countWhere('pslms_media_progress',$shopId,'completed=1'),
            'notifications_pending'=>$this->countWhere('pslms_notification',$shopId,"status IN ('pending','failed')"),
        ];
    }
    public function findIdempotency(int $tokenId,string $key): ?array {
        $row=$this->connection->fetchAssociative('SELECT body_hash,status,response_json FROM '._DB_PREFIX_.'pslms_api_idempotency WHERE token_id=? AND idempotency_key=? AND expires_at>NOW()',[$tokenId,$key]);
        if ($row===false) { return null; }
        $response=json_decode((string)($row['response_json']??'[]'),true);
        return ['body_hash'=>(string)$row['body_hash'],'status'=>(int)$row['status'],'response'=>is_array($response)?$response:[]];
    }
    public function saveIdempotency(int $shopId,int $tokenId,string $key,string $bodyHash,int $status,array $response): void {
        $now=new \DateTimeImmutable();
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_api_idempotency (id_shop,token_id,idempotency_key,body_hash,status,response_json,expires_at,created_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE body_hash=VALUES(body_hash),status=VALUES(status),response_json=VALUES(response_json),expires_at=VALUES(expires_at)',
            [$shopId,$tokenId,$key,$bodyHash,$status,json_encode($response,JSON_THROW_ON_ERROR),$now->modify('+7 days')->format('Y-m-d H:i:s'),$now->format('Y-m-d H:i:s')]);
    }
    public function createEnrolment(int $shopId,int $courseId,int $customerId,?string $startsAt,?string $endsAt,string $sourceId): array {
        if (!$this->tableExists('pslms_enrolment')) { throw new \DomainException('Enrolment module is not installed.'); }
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement("INSERT INTO "._DB_PREFIX_."pslms_enrolment (id_shop,course_id,customer_id,method,status,source_type,source_id,starts_at,ends_at,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE updated_at=VALUES(updated_at)",
            [$shopId,$courseId,$customerId,'manual','active','api',$sourceId,$startsAt,$endsAt,$now,$now]);
        $row=$this->connection->fetchAssociative('SELECT id_pslms_enrolment AS id,course_id,customer_id,method,status,starts_at,ends_at,created_at,updated_at FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? AND course_id=? AND customer_id=? AND method=? AND source_type=? AND source_id=?',[$shopId,$courseId,$customerId,'manual','api',$sourceId]);
        if ($row!==false && $this->tableExists('pslms_outbox_event')) {
            $this->connection->insert(_DB_PREFIX_.'pslms_outbox_event',['id_shop'=>$shopId,'event_name'=>'StudentEnrolled','payload_json'=>json_encode(['course_id'=>$courseId,'customer_id'=>$customerId,'enrolment_id'=>(int)$row['id']],JSON_THROW_ON_ERROR),'occurred_at'=>$now,'processed_at'=>null]);
        }
        return $row===false?[]:$row;
    }
    public function updateEnrolmentStatus(int $shopId,int $enrolmentId,string $status): ?array {
        if (!$this->tableExists('pslms_enrolment')) { return null; }
        $affected=$this->connection->update(_DB_PREFIX_.'pslms_enrolment',['status'=>$status,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_enrolment'=>$enrolmentId]);
        $row=$this->connection->fetchAssociative('SELECT id_pslms_enrolment AS id,course_id,customer_id,method,status,starts_at,ends_at,created_at,updated_at FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? AND id_pslms_enrolment=?',[$shopId,$enrolmentId]);
        return $row===false?null:$row;
    }
    public function queueNotification(int $shopId,int $customerId,string $body,array $channels,string $dedupeBase): array {
        if (!$this->tableExists('pslms_notification')) { throw new \DomainException('Communication module is not installed.'); }
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s'); $ids=[];
        foreach ($channels as $channel) {
            if ($channel!=='internal' && $this->tableExists('pslms_notification_preference')) {
                $enabled=$this->connection->fetchOne('SELECT enabled FROM '._DB_PREFIX_.'pslms_notification_preference WHERE id_shop=? AND customer_id=? AND channel=?',[$shopId,$customerId,$channel]);
                if ($enabled!==false && !(bool)$enabled) { continue; }
            }
            $dedupe=hash('sha256',$dedupeBase.':'.$channel);
            $affected=$this->connection->executeStatement("INSERT IGNORE INTO "._DB_PREFIX_."pslms_notification (id_shop,customer_id,event_name,channel,subject,body,dedupe_key,status,attempts,payload_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)",
                [$shopId,$customerId,'ManualMessage',$channel,'Message from course',$body,$dedupe,'pending',0,json_encode(['source'=>'api'],JSON_THROW_ON_ERROR),$now,$now]);
            if ($affected>0) { $ids[]=(int)$this->connection->lastInsertId(); }
        }
        return ['customer_id'=>$customerId,'channels'=>$channels,'notification_ids'=>$ids];
    }
    public function grantRole(int $shopId,int $customerId,string $role,int $courseId): array {
        if (!$this->tableExists('pslms_identity_role')) { throw new \DomainException('Identity module is not installed.'); }
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_identity_role (id_shop,customer_id,role,course_id,granted_by,granted_at) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE granted_at=VALUES(granted_at)',
            [$shopId,$customerId,$role,$courseId,null,(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return ['customer_id'=>$customerId,'role'=>$role,'course_id'=>$courseId];
    }
    public function studentCertificates(int $shopId,int $customerId): array {
        if (!$this->tableExists('pslms_certificate')) { return []; }
        return $this->rows('SELECT id_pslms_certificate AS id,course_id,public_code,course_title,workload_minutes,completed_at,issued_at,status FROM '._DB_PREFIX_.'pslms_certificate WHERE id_shop=? AND customer_id=? ORDER BY issued_at DESC',[$shopId,$customerId]);
    }
    private function countWhere(string $table,int $shopId,string $where): ?int {
        if (!$this->tableExists($table)) { return null; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."{$table} WHERE id_shop=? AND {$where}",[$shopId]);
    }
    private function rows(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); } catch (\Doctrine\DBAL\Exception) { return []; }
    }
    private function tableExists(string $table): bool { return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false; }
    private function hydrateToken(array $r): ApiToken {
        $scopes=json_decode((string)$r['scopes_json'],true);
        return new ApiToken((int)$r['id_shop'],(string)$r['name'],(string)$r['token_hash'],is_array($scopes)?$scopes:[],(int)$r['rate_limit_per_minute'],(string)($r['allowed_ips']??''),$r['last_used_at']!==null?(string)$r['last_used_at']:null,$r['revoked_at']!==null?(string)$r['revoked_at']:null,(int)$r['id_pslms_api_token']);
    }
}
