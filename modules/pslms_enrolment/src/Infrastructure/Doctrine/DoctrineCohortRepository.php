<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Enrolment\Domain\Cohort;
use Pslms\Enrolment\Domain\Port\CohortRepositoryInterface;
final class DoctrineCohortRepository implements CohortRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function save(Cohort $c): int {
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_cohort (id_shop,code,title,visible) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),visible=VALUES(visible)',[$c->shopId,$c->code,$c->title,$c->visible?1:0]);
        return (int)$this->connection->fetchOne('SELECT id_pslms_cohort FROM '._DB_PREFIX_.'pslms_cohort WHERE id_shop=? AND code=?',[$c->shopId,$c->code]);
    }
    public function listByShop(int $shopId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_cohort WHERE id_shop=? ORDER BY title',[$shopId]);
        return array_map(fn(array $r):Cohort=>new Cohort((int)$r['id_shop'],(string)$r['code'],(string)$r['title'],(bool)$r['visible'],(int)$r['id_pslms_cohort']),$rows);
    }
    public function addMember(int $shopId,int $cohortId,int $customerId): void {
        $this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_cohort_member (id_shop,cohort_id,customer_id) VALUES (?,?,?)',[$shopId,$cohortId,$customerId]);
    }
    public function addCourse(int $shopId,int $cohortId,int $courseId,?int $accessDays): void {
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_cohort_course (id_shop,cohort_id,course_id,access_days) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE access_days=VALUES(access_days)',[$shopId,$cohortId,$courseId,$accessDays]);
    }
    public function memberCustomerIds(int $shopId,int $cohortId): array {
        return array_map('intval',$this->connection->fetchFirstColumn('SELECT customer_id FROM '._DB_PREFIX_.'pslms_cohort_member WHERE id_shop=? AND cohort_id=?',[$shopId,$cohortId]));
    }
    public function courses(int $shopId,int $cohortId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT course_id,access_days FROM '._DB_PREFIX_.'pslms_cohort_course WHERE id_shop=? AND cohort_id=?',[$shopId,$cohortId]);
        return array_map(fn(array $r):array=>['courseId'=>(int)$r['course_id'],'accessDays'=>isset($r['access_days'])?(int)$r['access_days']:null],$rows);
    }
    public function consumeEnrolmentKey(int $shopId,int $courseId,string $plainKey,\DateTimeImmutable $now): bool {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_enrolment_key WHERE id_shop=? AND course_id=?',[$shopId,$courseId]);
        foreach ($rows as $row) {
            if (!password_verify($plainKey,(string)$row['key_hash'])) { continue; }
            if (!empty($row['expires_at']) && $now>new \DateTimeImmutable((string)$row['expires_at'])) { return false; }
            if ($row['max_uses']!==null && (int)$row['used_count']>=(int)$row['max_uses']) { return false; }
            $affected=$this->connection->executeStatement('UPDATE '._DB_PREFIX_.'pslms_enrolment_key SET used_count=used_count+1 WHERE id_pslms_enrolment_key=? AND (max_uses IS NULL OR used_count<max_uses)',[(int)$row['id_pslms_enrolment_key']]);
            return $affected===1;
        }
        return false;
    }
}
