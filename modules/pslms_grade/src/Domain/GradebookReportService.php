<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
use Doctrine\DBAL\Connection;
/** Gradebook completo: grader, overview, singleview, summary, history, outcomes e escala. */
final class GradebookReportService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function grader(int $shopId,int $courseId): array {
        return $this->safe(
            "SELECT g.customer_id,i.id_pslms_grade_item AS item_id,i.title,i.max_grade,g.grade,g.feedback,g.source,g.overridden
             FROM `{$this->prefix}pslms_grade_item` i
             LEFT JOIN `{$this->prefix}pslms_grade_grade` g ON g.id_shop=i.id_shop AND g.item_id=i.id_pslms_grade_item
             WHERE i.id_shop=:shop AND i.course_id=:course ORDER BY g.customer_id,i.title",
            ['shop'=>$shopId,'course'=>$courseId]
        );
    }
    public function overview(int $shopId,int $customerId): array {
        return $this->safe(
            "SELECT course_id,COUNT(*) AS grades,COALESCE(AVG(grade),0) AS average_grade FROM `{$this->prefix}pslms_grade_grade` WHERE id_shop=:shop AND customer_id=:customer GROUP BY course_id",
            ['shop'=>$shopId,'customer'=>$customerId]
        );
    }
    public function singleView(int $shopId,int $courseId,int $customerId): array {
        return $this->safe(
            "SELECT i.title,i.max_grade,g.grade,g.feedback FROM `{$this->prefix}pslms_grade_item` i
             LEFT JOIN `{$this->prefix}pslms_grade_grade` g ON g.id_shop=i.id_shop AND g.item_id=i.id_pslms_grade_item AND g.customer_id=:customer
             WHERE i.id_shop=:shop AND i.course_id=:course ORDER BY i.title",
            ['shop'=>$shopId,'course'=>$courseId,'customer'=>$customerId]
        );
    }
    public function summary(int $shopId,int $courseId): array {
        return $this->safe(
            "SELECT i.title,COUNT(g.id_pslms_grade_grade) AS graded,COALESCE(AVG(g.grade),0) AS average_grade,COALESCE(MIN(g.grade),0) AS min_grade,COALESCE(MAX(g.grade),0) AS max_grade
             FROM `{$this->prefix}pslms_grade_item` i
             LEFT JOIN `{$this->prefix}pslms_grade_grade` g ON g.id_shop=i.id_shop AND g.item_id=i.id_pslms_grade_item
             WHERE i.id_shop=:shop AND i.course_id=:course GROUP BY i.id_pslms_grade_item,i.title ORDER BY i.title",
            ['shop'=>$shopId,'course'=>$courseId]
        );
    }
    public function history(int $shopId,int $courseId): array {
        return $this->safe(
            "SELECT action,entity_id,metadata_json,created_at FROM `{$this->prefix}pslms_audit_log` WHERE id_shop=:shop AND entity_type LIKE 'grade%' ORDER BY id_pslms_audit_log DESC LIMIT 100",
            ['shop'=>$shopId]
        );
    }
    public function createOutcome(int $shopId,int $courseId,string $code,string $title,string $scale='not_yet,developing,competent,proficient'): int {
        $this->ensureOutcomeTable();
        $this->connection->insert($this->prefix.'pslms_grade_outcome',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'code'=>$code,'title'=>$title,'scale'=>$scale,'created_at'=>gmdate('Y-m-d H:i:s'),
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function rateOutcome(int $shopId,int $outcomeId,int $customerId,string $rating): void {
        $this->ensureOutcomeTable();
        $this->connection->executeStatement(
            "INSERT INTO `{$this->prefix}pslms_grade_outcome_rating` (id_shop,outcome_id,customer_id,rating,created_at,updated_at) VALUES (:shop,:outcome,:customer,:rating,:now,:now)
             ON DUPLICATE KEY UPDATE rating=VALUES(rating), updated_at=VALUES(updated_at)",
            ['shop'=>$shopId,'outcome'=>$outcomeId,'customer'=>$customerId,'rating'=>$rating,'now'=>gmdate('Y-m-d H:i:s')]
        );
    }
    public function outcomes(int $shopId,int $courseId,?int $customerId=null): array {
        $this->ensureOutcomeTable();
        return $this->safe(
            "SELECT o.*,r.rating FROM `{$this->prefix}pslms_grade_outcome` o
             LEFT JOIN `{$this->prefix}pslms_grade_outcome_rating` r ON r.id_shop=o.id_shop AND r.outcome_id=o.id_pslms_grade_outcome AND r.customer_id=:customer
             WHERE o.id_shop=:shop AND o.course_id=:course ORDER BY o.code",
            ['shop'=>$shopId,'course'=>$courseId,'customer'=>$customerId??0]
        );
    }
    /** Escala customizada: percentual vira rotulo pela faixa. */
    public function scaleLabel(float $percent,array $scale): string {
        ksort($scale);
        $label='';
        foreach ($scale as $min=>$name) {
            if ($percent>=(float)$min) { $label=(string)$name; }
        }
        return $label;
    }
    private function ensureOutcomeTable(): void {
        $this->connection->executeStatement("CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_grade_outcome` (`id_pslms_grade_outcome` INT UNSIGNED AUTO_INCREMENT, `id_shop` INT UNSIGNED NOT NULL, `course_id` INT UNSIGNED NOT NULL, `code` VARCHAR(64) NOT NULL, `title` VARCHAR(255) NOT NULL, `scale` VARCHAR(255) NOT NULL, `created_at` DATETIME NOT NULL, PRIMARY KEY (`id_pslms_grade_outcome`), KEY `idx_shop_course` (`id_shop`,`course_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->connection->executeStatement("CREATE TABLE IF NOT EXISTS `{$this->prefix}pslms_grade_outcome_rating` (`id_shop` INT UNSIGNED NOT NULL, `outcome_id` INT UNSIGNED NOT NULL, `customer_id` INT UNSIGNED NOT NULL, `rating` VARCHAR(64) NOT NULL, `created_at` DATETIME NOT NULL, `updated_at` DATETIME NOT NULL, PRIMARY KEY (`id_shop`,`outcome_id`,`customer_id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
    private function safe(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); }
        catch (\Doctrine\DBAL\Exception) { return []; }
    }
}
