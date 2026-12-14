<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\Port\AccessCheckerInterface;
final class DoctrineAccessChecker implements AccessCheckerInterface {
    public function __construct(private readonly Connection $connection) {}
    public function denyReason(int $shopId,int $courseId,int $customerId): ?string {
        if ($customerId<=0) { return 'not_logged_in'; }
        if ($this->canReview($shopId,$courseId,$customerId)) { return null; }
        if (!$this->tableExists('pslms_enrolment')) { return 'not_enrolled'; }
        $row=$this->connection->fetchAssociative('SELECT status,starts_at,ends_at FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? AND course_id=? AND customer_id=? ORDER BY created_at DESC',[$shopId,$courseId,$customerId]);
        if ($row===false) { return 'not_enrolled'; }
        if ((string)$row['status']!=='active') { return 'enrolment_'.(string)$row['status']; }
        $now=new \DateTimeImmutable('now');
        if (!empty($row['starts_at'])&&$now<new \DateTimeImmutable((string)$row['starts_at'])) { return 'enrolment_not_started'; }
        if (!empty($row['ends_at'])&&$now>new \DateTimeImmutable((string)$row['ends_at'])) { return 'enrolment_expired'; }
        return null;
    }
    public function canReview(int $shopId,int $courseId,int $customerId): bool {
        if (!$this->tableExists('pslms_identity_role')) { return false; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."pslms_identity_role WHERE id_shop=? AND customer_id=? AND role IN ('teacher','manager') AND (course_id=0 OR course_id=?)",[$shopId,$customerId,$courseId])>0;
    }
    private function tableExists(string $table): bool { return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false; }
}
