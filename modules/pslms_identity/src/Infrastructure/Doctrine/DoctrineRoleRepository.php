<?php
declare(strict_types=1);
namespace Pslms\Identity\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Identity\Domain\Port\RoleRepositoryInterface;
use Pslms\Identity\Domain\RoleAssignment;
final class DoctrineRoleRepository implements RoleRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function save(RoleAssignment $a): int {
        $this->connection->executeStatement(
            'INSERT INTO '._DB_PREFIX_.'pslms_identity_role (id_shop,customer_id,role,course_id,granted_by,granted_at) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE granted_by=VALUES(granted_by),granted_at=VALUES(granted_at)',
            [$a->shopId,$a->customerId,$a->role,$a->courseId,$a->grantedBy,(new \DateTimeImmutable())->format('Y-m-d H:i:s')]
        );
        $id = $this->connection->fetchOne('SELECT id_pslms_identity_role FROM '._DB_PREFIX_.'pslms_identity_role WHERE id_shop=? AND customer_id=? AND role=? AND course_id=?', [$a->shopId,$a->customerId,$a->role,$a->courseId]);
        return (int)$id;
    }
    public function delete(int $shopId, int $id): void {
        $this->connection->delete(_DB_PREFIX_.'pslms_identity_role', ['id_shop'=>$shopId,'id_pslms_identity_role'=>$id]);
    }
    public function listForCustomer(int $shopId, int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_identity_role WHERE id_shop=? AND customer_id=? ORDER BY course_id,role',[$shopId,$customerId]);
        return array_map(fn(array $r): RoleAssignment => $this->hydrate($r), $rows);
    }
    public function listByShop(int $shopId, int $limit = 200): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_identity_role WHERE id_shop=? ORDER BY customer_id,course_id,role LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r): RoleAssignment => $this->hydrate($r), $rows);
    }
    private function hydrate(array $r): RoleAssignment {
        return new RoleAssignment((int)$r['id_shop'],(int)$r['customer_id'],(string)$r['role'],(int)$r['course_id'],isset($r['granted_by'])?(int)$r['granted_by']:null,(int)$r['id_pslms_identity_role']);
    }
}
