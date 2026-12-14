<?php
declare(strict_types=1);
namespace Pslms\Grade\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Grade\Domain\Port\RubricRepositoryInterface;
use Pslms\Grade\Domain\Rubric;
final class DoctrineRubricRepository implements RubricRepositoryInterface {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function save(Rubric $rubric): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_grade_rubric',[
            'id_shop'=>$rubric->shopId,'course_id'=>$rubric->courseId,'title'=>$rubric->title,'kind'=>$rubric->kind,
            'criteria_json'=>json_encode($rubric->criteria,JSON_THROW_ON_ERROR),'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function find(int $shopId,int $rubricId): ?Rubric {
        $row=$this->connection->fetchAssociative("SELECT * FROM `{$this->prefix}pslms_grade_rubric` WHERE id_shop=:shop AND id_pslms_grade_rubric=:id",['shop'=>$shopId,'id'=>$rubricId]);
        return $row?$this->hydrate($row):null;
    }
    public function rubrics(int $shopId,int $courseId): array {
        $rows=$this->connection->fetchAllAssociative("SELECT * FROM `{$this->prefix}pslms_grade_rubric` WHERE id_shop=:shop AND course_id=:course ORDER BY id_pslms_grade_rubric DESC",['shop'=>$shopId,'course'=>$courseId]);
        return array_map(fn(array $row):Rubric=>$this->hydrate($row),$rows);
    }
    public function saveGrading(int $shopId,int $rubricId,int $courseId,int $customerId,?int $itemId,?int $activityId,array $selections,array $result,string $feedback,?int $actorId): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_grade_rubric_grading',[
            'id_shop'=>$shopId,'rubric_id'=>$rubricId,'course_id'=>$courseId,'customer_id'=>$customerId,
            'item_id'=>$itemId,'activity_id'=>$activityId,
            'selections_json'=>json_encode($selections,JSON_THROW_ON_ERROR),
            'result_json'=>json_encode($result,JSON_THROW_ON_ERROR),
            'points'=>$result['points'],'max_points'=>$result['max_points'],'percent'=>$result['percent'],
            'feedback'=>$feedback,'actor_id'=>$actorId,'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function gradings(int $shopId,int $courseId): array {
        return $this->connection->fetchAllAssociative("SELECT * FROM `{$this->prefix}pslms_grade_rubric_grading` WHERE id_shop=:shop AND course_id=:course ORDER BY id_pslms_grade_rubric_grading DESC LIMIT 100",['shop'=>$shopId,'course'=>$courseId]);
    }
    private function hydrate(array $row): Rubric {
        return new Rubric((int)$row['id_shop'],(int)$row['course_id'],(string)$row['title'],(string)$row['kind'],
            json_decode((string)$row['criteria_json'],true,512,JSON_THROW_ON_ERROR),(int)$row['id_pslms_grade_rubric']);
    }
}
