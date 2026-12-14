<?php
declare(strict_types=1);
namespace Pslms\Course\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Course\Domain\Course;
use Pslms\Course\Domain\CourseCategory;
use Pslms\Course\Domain\CourseSection;
use Pslms\Course\Domain\Port\CourseRepositoryInterface;
final class DoctrineCourseRepository implements CourseRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function save(Course $c): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $data=['id_shop'=>$c->shopId,'code'=>$c->code,'slug'=>$c->slug,'title'=>$c->title,'summary'=>$c->summary,'format'=>$c->format,'visible'=>$c->visible?1:0,'start_at'=>$c->startAt?->format('Y-m-d H:i:s'),'end_at'=>$c->endAt?->format('Y-m-d H:i:s'),'workload_minutes'=>$c->workloadMinutes,'access_days'=>$c->accessDays,'updated_at'=>$now];
        if ($c->id===null) {
            $data['created_at']=$now;
            $this->connection->insert(_DB_PREFIX_.'pslms_course',$data);
            return (int)$this->connection->lastInsertId();
        }
        $this->connection->update(_DB_PREFIX_.'pslms_course',$data,['id_shop'=>$c->shopId,'id_pslms_course'=>$c->id]);
        return $c->id;
    }
    public function find(int $shopId,int $courseId): ?Course {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND id_pslms_course=?',[$shopId,$courseId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function findBySlug(int $shopId,string $slug): ?Course {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $row===false?null:$this->hydrate($row);
    }
    public function listByShop(int $shopId,int $limit=200): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? ORDER BY title LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):Course=>$this->hydrate($r),$rows);
    }
    public function coursesByProduct(int $shopId,int $productId,int $productAttributeId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT c.* FROM '._DB_PREFIX_.'pslms_course c INNER JOIN '._DB_PREFIX_.'pslms_course_product cp ON cp.course_id=c.id_pslms_course AND cp.id_shop=c.id_shop WHERE c.id_shop=? AND cp.product_id=? AND (cp.product_attribute_id=? OR cp.product_attribute_id=0) ORDER BY cp.position,c.title',[$shopId,$productId,$productAttributeId]);
        return array_map(fn(array $r):Course=>$this->hydrate($r),$rows);
    }
    public function linkProduct(int $shopId,int $courseId,int $productId,int $productAttributeId): void {
        $this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_course_product (id_shop,course_id,product_id,product_attribute_id,position) VALUES (?,?,?,?,0)',[$shopId,$courseId,$productId,$productAttributeId]);
    }
    public function unlinkProduct(int $shopId,int $courseId,int $productId,int $productAttributeId): void {
        $this->connection->delete(_DB_PREFIX_.'pslms_course_product',['id_shop'=>$shopId,'course_id'=>$courseId,'product_id'=>$productId,'product_attribute_id'=>$productAttributeId]);
    }
    public function saveSection(CourseSection $s): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_course_section',['id_shop'=>$s->shopId,'course_id'=>$s->courseId,'title'=>$s->title,'summary'=>$s->summary,'position'=>$s->position,'visible'=>$s->visible?1:0,'available_from'=>$s->availableFrom?->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function sections(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course_section WHERE id_shop=? AND course_id=? ORDER BY position,id_pslms_course_section',[$shopId,$courseId]);
        return array_map(fn(array $r):CourseSection=>new CourseSection((int)$r['id_shop'],(int)$r['course_id'],(string)$r['title'],(string)($r['summary']??''),(int)$r['position'],(bool)$r['visible'],!empty($r['available_from'])?new \DateTimeImmutable((string)$r['available_from']):null,(int)$r['id_pslms_course_section']),$rows);
    }
    public function saveCategory(CourseCategory $c): int {
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_course_category (id_shop,parent_id,title,slug,position,visible) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),parent_id=VALUES(parent_id),position=VALUES(position),visible=VALUES(visible)',[$c->shopId,$c->parentId,$c->title,$c->slug,$c->position,$c->visible?1:0]);
        return (int)$this->connection->fetchOne('SELECT id_pslms_course_category FROM '._DB_PREFIX_.'pslms_course_category WHERE id_shop=? AND slug=?',[$c->shopId,$c->slug]);
    }
    public function categories(int $shopId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_course_category WHERE id_shop=? ORDER BY position,title',[$shopId]);
        return array_map(fn(array $r):CourseCategory=>new CourseCategory((int)$r['id_shop'],(string)$r['title'],(string)$r['slug'],(int)$r['parent_id'],(int)$r['position'],(bool)$r['visible'],(int)$r['id_pslms_course_category']),$rows);
    }
    public function linkCategory(int $shopId,int $courseId,int $categoryId): void {
        $this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_course_category_link (id_shop,course_id,category_id) VALUES (?,?,?)',[$shopId,$courseId,$categoryId]);
    }
    private function hydrate(array $r): Course {
        return new Course((int)$r['id_shop'],(string)$r['code'],(string)$r['slug'],(string)$r['title'],(string)($r['summary']??''),(string)$r['format'],(bool)$r['visible'],!empty($r['start_at'])?new \DateTimeImmutable((string)$r['start_at']):null,!empty($r['end_at'])?new \DateTimeImmutable((string)$r['end_at']):null,isset($r['workload_minutes'])?(int)$r['workload_minutes']:null,isset($r['access_days'])?(int)$r['access_days']:null,(int)$r['id_pslms_course']);
    }
}
