<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\Activity;
use Pslms\Activities\Domain\Completion;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
final class DoctrineActivityRepository implements ActivityRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function save(Activity $a): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $data=['id_shop'=>$a->shopId,'course_id'=>$a->courseId,'section_id'=>$a->sectionId,'type'=>$a->type,'title'=>$a->title,'summary'=>$a->summary,'content_json'=>json_encode($a->content,JSON_THROW_ON_ERROR),'position'=>$a->position,'visible'=>$a->visible?1:0,'completion_mode'=>$a->completionMode,'updated_at'=>$now];
        if ($a->id===null) { $data['created_at']=$now; $this->connection->insert(_DB_PREFIX_.'pslms_activity',$data); return (int)$this->connection->lastInsertId(); }
        $this->connection->update(_DB_PREFIX_.'pslms_activity',$data,['id_shop'=>$a->shopId,'id_pslms_activity'=>$a->id]);
        return $a->id;
    }
    public function find(int $shopId,int $activityId): ?Activity {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_activity WHERE id_shop=? AND id_pslms_activity=?',[$shopId,$activityId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function listForCourse(int $shopId,int $courseId,bool $onlyVisible): array {
        $sql='SELECT * FROM '._DB_PREFIX_.'pslms_activity WHERE id_shop=? AND course_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY section_id,position,id_pslms_activity';
        $rows=$this->connection->fetchAllAssociative($sql,[$shopId,$courseId]);
        return array_map(fn(array $r):Activity=>$this->hydrate($r),$rows);
    }
    public function listByShop(int $shopId,int $limit=200): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_activity WHERE id_shop=? ORDER BY course_id,section_id,position LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):Activity=>$this->hydrate($r),$rows);
    }
    public function archive(int $shopId,int $activityId): void {
        $this->connection->update(_DB_PREFIX_.'pslms_activity',['visible'=>0,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_activity'=>$activityId]);
    }
    public function findCompletion(int $shopId,int $activityId,int $customerId): ?Completion {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_activity_completion WHERE id_shop=? AND activity_id=? AND customer_id=?',[$shopId,$activityId,$customerId]);
        return $row===false?null:$this->hydrateCompletion($row);
    }
    public function saveCompletion(Completion $c): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement(
            'INSERT INTO '._DB_PREFIX_.'pslms_activity_completion (id_shop,activity_id,course_id,customer_id,status,completed_at,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status),completed_at=COALESCE(completed_at,VALUES(completed_at)),updated_at=VALUES(updated_at)',
            [$c->shopId,$c->activityId,$c->courseId,$c->customerId,$c->status,$c->completedAt?->format('Y-m-d H:i:s'),$now,$now]
        );
    }
    public function completionsForCustomer(int $shopId,int $courseId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_activity_completion WHERE id_shop=? AND course_id=? AND customer_id=?',[$shopId,$courseId,$customerId]);
        $indexed=[];
        foreach ($rows as $row) { $completion=$this->hydrateCompletion($row); $indexed[$completion->activityId]=$completion; }
        return $indexed;
    }
    public function courseIdBySlug(int $shopId,string $slug): ?int {
        if (!$this->tableExists('pslms_course')) { return null; }
        $id=$this->connection->fetchOne('SELECT id_pslms_course FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $id===false?null:(int)$id;
    }
    public function sectionsForCourse(int $shopId,int $courseId): array {
        if (!$this->tableExists('pslms_course_section')) { return []; }
        $rows=$this->connection->fetchAllAssociative('SELECT id_pslms_course_section,title,position FROM '._DB_PREFIX_.'pslms_course_section WHERE id_shop=? AND course_id=? AND visible=1 ORDER BY position,id_pslms_course_section',[$shopId,$courseId]);
        $indexed=[];
        foreach ($rows as $r) { $indexed[(int)$r['id_pslms_course_section']]=['id'=>(int)$r['id_pslms_course_section'],'title'=>(string)$r['title'],'position'=>(int)$r['position']]; }
        return $indexed;
    }
    private function tableExists(string $table): bool { return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false; }
    private function hydrate(array $r): Activity {
        $content=json_decode((string)($r['content_json']??'[]'),true);
        return new Activity((int)$r['id_shop'],(int)$r['course_id'],(int)$r['section_id'],(string)$r['type'],(string)$r['title'],(string)($r['summary']??''),is_array($content)?$content:[],(int)$r['position'],(bool)$r['visible'],(string)$r['completion_mode'],(int)$r['id_pslms_activity']);
    }
    private function hydrateCompletion(array $r): Completion {
        return new Completion((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(int)$r['customer_id'],(string)$r['status'],!empty($r['completed_at'])?new \DateTimeImmutable((string)$r['completed_at']):null);
    }
}
