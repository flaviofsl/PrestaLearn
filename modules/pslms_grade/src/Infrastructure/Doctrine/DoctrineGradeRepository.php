<?php
declare(strict_types=1);
namespace Pslms\Grade\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Grade\Domain\Grade;
use Pslms\Grade\Domain\GradeCategory;
use Pslms\Grade\Domain\GradeItem;
use Pslms\Grade\Domain\Port\GradeRepositoryInterface;
final class DoctrineGradeRepository implements GradeRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveCategory(GradeCategory $c): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_grade_category',['id_shop'=>$c->shopId,'course_id'=>$c->courseId,'title'=>$c->title,'aggregation'=>$c->aggregation,'weight'=>$c->weight,'position'=>$c->position,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function categories(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_grade_category WHERE id_shop=? AND course_id=? ORDER BY position,id_pslms_grade_category',[$shopId,$courseId]);
        return array_map(fn(array $r):GradeCategory=>new GradeCategory((int)$r['id_shop'],(int)$r['course_id'],(string)$r['title'],(string)$r['aggregation'],(float)$r['weight'],(int)$r['position'],(int)$r['id_pslms_grade_category']),$rows);
    }
    public function saveItem(GradeItem $i): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_grade_item',['id_shop'=>$i->shopId,'course_id'=>$i->courseId,'category_id'=>$i->categoryId,'activity_id'=>$i->activityId,'source_type'=>$i->sourceType,'title'=>$i->title,'max_grade'=>$i->maxGrade,'weight'=>$i->weight,'visible'=>$i->visible?1:0,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findItem(int $shopId,int $itemId): ?GradeItem {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_grade_item WHERE id_shop=? AND id_pslms_grade_item=?',[$shopId,$itemId]);
        return $row===false?null:$this->hydrateItem($row);
    }
    public function findItemByActivity(int $shopId,int $activityId,?string $sourceType=null): ?GradeItem {
        $sql='SELECT * FROM '._DB_PREFIX_.'pslms_grade_item WHERE id_shop=? AND activity_id=?'.($sourceType!==null?' AND source_type=?':'');
        $params=$sourceType!==null?[$shopId,$activityId,$sourceType]:[$shopId,$activityId];
        $row=$this->connection->fetchAssociative($sql,$params);
        return $row===false?null:$this->hydrateItem($row);
    }
    public function items(int $shopId,int $courseId,bool $onlyVisible=false): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_grade_item WHERE id_shop=? AND course_id=?'.($onlyVisible?' AND visible=1':'').' ORDER BY category_id,id_pslms_grade_item',[$shopId,$courseId]);
        return array_map(fn(array $r):GradeItem=>$this->hydrateItem($r),$rows);
    }
    public function saveGrade(Grade $g,bool $respectOverride=true): void {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $sql='INSERT INTO '._DB_PREFIX_.'pslms_grade_grade (id_shop,item_id,course_id,customer_id,grade,feedback,source,overridden,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE ';
        $sql.=$respectOverride
            ? 'grade=IF(overridden=1,grade,VALUES(grade)),feedback=IF(overridden=1,feedback,VALUES(feedback)),source=IF(overridden=1,source,VALUES(source)),updated_at=VALUES(updated_at)'
            : 'grade=VALUES(grade),feedback=VALUES(feedback),source=VALUES(source),overridden=VALUES(overridden),updated_at=VALUES(updated_at)';
        $this->connection->executeStatement($sql,[$g->shopId,$g->itemId,$g->courseId,$g->customerId,$g->grade,$g->feedback,$g->source,$g->overridden?1:0,$now,$now]);
    }
    public function gradesForCustomer(int $shopId,int $courseId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_grade_grade WHERE id_shop=? AND course_id=? AND customer_id=?',[$shopId,$courseId,$customerId]);
        $indexed=[]; foreach($rows as $r){$grade=$this->hydrateGrade($r);$indexed[$grade->itemId]=$grade;}
        return $indexed;
    }
    public function gradesForCourse(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_grade_grade WHERE id_shop=? AND course_id=? ORDER BY customer_id,item_id',[$shopId,$courseId]);
        return array_map(fn(array $r):Grade=>$this->hydrateGrade($r),$rows);
    }
    public function letters(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT letter,min_percent FROM '._DB_PREFIX_.'pslms_grade_letter WHERE id_shop=? AND course_id=? ORDER BY min_percent DESC',[$shopId,$courseId]);
        return array_map(fn(array $r):array=>['letter'=>(string)$r['letter'],'min_percent'=>(float)$r['min_percent']],$rows);
    }
    public function courseIdBySlug(int $shopId,string $slug): ?int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course'")===false) { return null; }
        $id=$this->connection->fetchOne('SELECT id_pslms_course FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $id===false?null:(int)$id;
    }
    private function hydrateItem(array $r): GradeItem { return new GradeItem((int)$r['id_shop'],(int)$r['course_id'],(int)$r['category_id'],isset($r['activity_id'])?(int)$r['activity_id']:null,(string)$r['source_type'],(string)$r['title'],(float)$r['max_grade'],(float)$r['weight'],(bool)$r['visible'],(int)$r['id_pslms_grade_item']); }
    private function hydrateGrade(array $r): Grade { return new Grade((int)$r['id_shop'],(int)$r['item_id'],(int)$r['course_id'],(int)$r['customer_id'],(float)$r['grade'],(string)($r['feedback']??''),(string)$r['source'],(bool)$r['overridden'],(int)$r['id_pslms_grade_grade']); }
}
