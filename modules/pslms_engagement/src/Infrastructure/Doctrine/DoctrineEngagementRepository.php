<?php
declare(strict_types=1);
namespace Pslms\Engagement\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
final class DoctrineEngagementRepository {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function saveEvent(int $shopId,?int $courseId,?int $customerId,?int $groupId,string $title,string $description,string $type,\DateTimeImmutable $startsAt,?\DateTimeImmutable $endsAt): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_calendar_event',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'customer_id'=>$customerId,'group_id'=>$groupId,
            'title'=>$title,'description'=>$description,'event_type'=>$type,
            'starts_at'=>$startsAt->format('Y-m-d H:i:s'),'ends_at'=>$endsAt?->format('Y-m-d H:i:s'),
            'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function upcomingForCustomer(int $shopId,int $customerId,int $days): array {
        $from=gmdate('Y-m-d H:i:s');
        $to=gmdate('Y-m-d H:i:s',time()+$days*86400);
        return $this->connection->fetchAllAssociative(
            "SELECT DISTINCT e.* FROM `{$this->prefix}pslms_calendar_event` e
             LEFT JOIN `{$this->prefix}pslms_enrolment` en ON en.id_shop=e.id_shop AND en.course_id=e.course_id AND en.customer_id=:customer AND en.status='active'
             LEFT JOIN `{$this->prefix}pslms_course_group_member` gm ON gm.id_shop=e.id_shop AND gm.group_id=e.group_id AND gm.customer_id=:customer
             WHERE e.id_shop=:shop AND e.starts_at BETWEEN :from AND :to
               AND (e.customer_id=:customer OR en.customer_id IS NOT NULL OR gm.customer_id IS NOT NULL)
             ORDER BY e.starts_at",
            ['shop'=>$shopId,'customer'=>$customerId,'from'=>$from,'to'=>$to]
        );
    }
    public function events(int $shopId,?int $courseId=null): array {
        $sql="SELECT * FROM `{$this->prefix}pslms_calendar_event` WHERE id_shop=:shop";
        $params=['shop'=>$shopId];
        if ($courseId!==null&&$courseId>0) { $sql.=' AND course_id=:course'; $params['course']=$courseId; }
        return $this->connection->fetchAllAssociative($sql.' ORDER BY starts_at DESC LIMIT 100',$params);
    }
    public function saveGroup(int $shopId,int $courseId,string $title,string $grouping,string $description): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_course_group',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'grouping'=>$grouping!==''?$grouping:null,
            'title'=>$title,'description'=>$description,'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function groups(int $shopId,?int $courseId=null): array {
        $sql="SELECT g.*, COUNT(m.customer_id) AS members FROM `{$this->prefix}pslms_course_group` g LEFT JOIN `{$this->prefix}pslms_course_group_member` m ON m.id_shop=g.id_shop AND m.group_id=g.id_pslms_course_group WHERE g.id_shop=:shop";
        $params=['shop'=>$shopId];
        if ($courseId!==null&&$courseId>0) { $sql.=' AND g.course_id=:course'; $params['course']=$courseId; }
        return $this->connection->fetchAllAssociative($sql.' GROUP BY g.id_pslms_course_group ORDER BY g.title',$params);
    }
    public function addGroupMember(int $shopId,int $groupId,int $customerId): void {
        $this->connection->executeStatement(
            "INSERT IGNORE INTO `{$this->prefix}pslms_course_group_member` (id_shop,group_id,customer_id,created_at) VALUES (:shop,:group,:customer,:now)",
            ['shop'=>$shopId,'group'=>$groupId,'customer'=>$customerId,'now'=>gmdate('Y-m-d H:i:s')]
        );
    }
    public function saveBadge(int $shopId,?int $courseId,string $title,string $description,string $criteriaType,string $criteriaValue): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_badge',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'title'=>$title,'description'=>$description,
            'criteria_type'=>$criteriaType,'criteria_value'=>$criteriaValue,'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function badges(int $shopId): array {
        return $this->connection->fetchAllAssociative("SELECT * FROM `{$this->prefix}pslms_badge` WHERE id_shop=:shop ORDER BY title",['shop'=>$shopId]);
    }
    public function badgesByCriteria(int $shopId,string $criteriaType,string $criteriaValue): array {
        return $this->connection->fetchAllAssociative(
            "SELECT * FROM `{$this->prefix}pslms_badge` WHERE id_shop=:shop AND criteria_type=:type AND criteria_value=:value",
            ['shop'=>$shopId,'type'=>$criteriaType,'value'=>$criteriaValue]
        );
    }
    public function awardBadge(int $shopId,int $badgeId,int $customerId,string $evidence): bool {
        return $this->connection->executeStatement(
            "INSERT IGNORE INTO `{$this->prefix}pslms_badge_award` (id_shop,badge_id,customer_id,evidence,awarded_at) VALUES (:shop,:badge,:customer,:evidence,:now)",
            ['shop'=>$shopId,'badge'=>$badgeId,'customer'=>$customerId,'evidence'=>$evidence,'now'=>gmdate('Y-m-d H:i:s')]
        )>0;
    }
    public function saveCompetency(int $shopId,?int $courseId,?int $parentId,string $code,string $title,string $description): int {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_competency',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'parent_id'=>$parentId,'code'=>$code,'title'=>$title,
            'description'=>$description,'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function competencies(int $shopId,?int $courseId=null): array {
        $sql="SELECT * FROM `{$this->prefix}pslms_competency` WHERE id_shop=:shop";
        $params=['shop'=>$shopId];
        if ($courseId!==null&&$courseId>0) { $sql.=' AND course_id=:course'; $params['course']=$courseId; }
        return $this->connection->fetchAllAssociative($sql.' ORDER BY code',$params);
    }
    public function rateCompetency(int $shopId,int $competencyId,int $customerId,string $rating,string $evidence,?int $actorId): void {
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->executeStatement(
            "INSERT INTO `{$this->prefix}pslms_competency_rating` (id_shop,competency_id,customer_id,rating,evidence,actor_id,created_at,updated_at)
             VALUES (:shop,:competency,:customer,:rating,:evidence,:actor,:now,:now)
             ON DUPLICATE KEY UPDATE rating=VALUES(rating), evidence=VALUES(evidence), actor_id=VALUES(actor_id), updated_at=VALUES(updated_at)",
            ['shop'=>$shopId,'competency'=>$competencyId,'customer'=>$customerId,'rating'=>$rating,'evidence'=>$evidence,'actor'=>$actorId,'now'=>$now]
        );
    }
    public function rating(int $shopId,int $competencyId,int $customerId): ?array {
        $row=$this->connection->fetchAssociative(
            "SELECT * FROM `{$this->prefix}pslms_competency_rating` WHERE id_shop=:shop AND competency_id=:competency AND customer_id=:customer",
            ['shop'=>$shopId,'competency'=>$competencyId,'customer'=>$customerId]
        );
        return $row?:null;
    }
}
