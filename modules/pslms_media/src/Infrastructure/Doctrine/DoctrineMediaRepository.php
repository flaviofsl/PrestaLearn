<?php
declare(strict_types=1);
namespace Pslms\Media\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Media\Domain\MediaItem;
use Pslms\Media\Domain\MediaProgress;
use Pslms\Media\Domain\Port\MediaRepositoryInterface;
final class DoctrineMediaRepository implements MediaRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveItem(MediaItem $i): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_media_item',['id_shop'=>$i->shopId,'course_id'=>$i->courseId,'section_id'=>$i->sectionId,'activity_id'=>$i->activityId,'title'=>$i->title,'kind'=>$i->kind,'source_type'=>$i->sourceType,'file_id'=>$i->fileId,'source_url'=>$i->sourceUrl,'poster_url'=>$i->posterUrl,'duration_seconds'=>$i->durationSeconds,'completion_percent'=>$i->completionPercent,'visible'=>$i->visible?1:0,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findItem(int $shopId,int $mediaId): ?MediaItem {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_media_item WHERE id_shop=? AND id_pslms_media_item=?',[$shopId,$mediaId]);
        return $row===false?null:$this->hydrateItem($row);
    }
    public function items(int $shopId,int $courseId,bool $onlyVisible=false): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_media_item WHERE id_shop=? AND course_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY section_id,id_pslms_media_item',[$shopId,$courseId]);
        return array_map(fn(array $r):MediaItem=>$this->hydrateItem($r),$rows);
    }
    public function saveCaption(int $shopId,int $mediaId,string $language,string $label,string $vttUrl): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_media_caption',['id_shop'=>$shopId,'media_id'=>$mediaId,'language'=>$language,'label'=>$label,'vtt_url'=>$vttUrl,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function captions(int $shopId,int $mediaId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT language,label,vtt_url FROM '._DB_PREFIX_.'pslms_media_caption WHERE id_shop=? AND media_id=? ORDER BY language',[$shopId,$mediaId]);
        return array_map(fn(array $r):array=>['language'=>(string)$r['language'],'label'=>(string)$r['label'],'vtt_url'=>(string)$r['vtt_url']],$rows);
    }
    public function saveProgress(MediaProgress $p): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_media_progress (id_shop,media_id,course_id,customer_id,position_seconds,max_position_seconds,duration_seconds,percent,completed,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE position_seconds=VALUES(position_seconds),max_position_seconds=VALUES(max_position_seconds),duration_seconds=VALUES(duration_seconds),percent=VALUES(percent),completed=VALUES(completed),updated_at=VALUES(updated_at)',[$p->shopId,$p->mediaId,$p->courseId,$p->customerId,$p->positionSeconds,$p->maxPositionSeconds,$p->durationSeconds,$p->percent,$p->completed?1:0,$now,$now]);
    }
    public function findProgress(int $shopId,int $mediaId,int $customerId): ?MediaProgress {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_media_progress WHERE id_shop=? AND media_id=? AND customer_id=?',[$shopId,$mediaId,$customerId]);
        return $row===false?null:$this->hydrateProgress($row);
    }
    public function progressForCustomer(int $shopId,int $courseId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_media_progress WHERE id_shop=? AND course_id=? AND customer_id=?',[$shopId,$courseId,$customerId]);
        $indexed=[]; foreach($rows as $r){$progress=$this->hydrateProgress($r);$indexed[$progress->mediaId]=$progress;}
        return $indexed;
    }
    public function courseIdBySlug(int $shopId,string $slug): ?int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course'")===false) { return null; }
        $id=$this->connection->fetchOne('SELECT id_pslms_course FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $id===false?null:(int)$id;
    }
    public function completeLinkedActivity(MediaItem $item,int $customerId): void {
        if ($item->activityId===null) { return; }
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_activity_completion'")===false) { return; }
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement("INSERT INTO "._DB_PREFIX_."pslms_activity_completion (id_shop,activity_id,course_id,customer_id,status,completed_at,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE status='completed',completed_at=COALESCE(completed_at,VALUES(completed_at)),updated_at=VALUES(updated_at)",[$item->shopId,$item->activityId,$item->courseId,$customerId,'completed',$now,$now,$now]);
    }
    private function hydrateItem(array $r): MediaItem { return new MediaItem((int)$r['id_shop'],(int)$r['course_id'],(int)$r['section_id'],isset($r['activity_id'])?(int)$r['activity_id']:null,(string)$r['title'],(string)$r['kind'],(string)$r['source_type'],isset($r['file_id'])?(int)$r['file_id']:null,(string)($r['source_url']??''),(string)($r['poster_url']??''),(int)$r['duration_seconds'],(float)$r['completion_percent'],(bool)$r['visible'],(int)$r['id_pslms_media_item']); }
    private function hydrateProgress(array $r): MediaProgress { return new MediaProgress((int)$r['id_shop'],(int)$r['media_id'],(int)$r['course_id'],(int)$r['customer_id'],(float)$r['position_seconds'],(float)$r['max_position_seconds'],(float)$r['duration_seconds'],(float)$r['percent'],(bool)$r['completed'],(int)$r['id_pslms_media_progress']); }
}
