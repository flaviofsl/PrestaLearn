<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Enrolment\Domain\Enrolment;
use Pslms\Enrolment\Domain\Port\EnrolmentRepositoryInterface;
final class DoctrineEnrolmentRepository implements EnrolmentRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function findByIdempotencyKey(int $shopId,int $courseId,int $customerId,string $method,string $sourceType,string $sourceId): ?Enrolment {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? AND course_id=? AND customer_id=? AND method=? AND source_type=? AND source_id=?',[$shopId,$courseId,$customerId,$method,$sourceType,$sourceId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function save(Enrolment $e): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_enrolment',[
            'id_shop'=>$e->shopId,'course_id'=>$e->courseId,'customer_id'=>$e->customerId,'method'=>$e->method,'status'=>$e->status,
            'source_type'=>$e->sourceType,'source_id'=>$e->sourceId,'order_id'=>$e->orderId,'order_detail_id'=>$e->orderDetailId,
            'starts_at'=>$e->startsAt?->format('Y-m-d H:i:s'),'ends_at'=>$e->endsAt?->format('Y-m-d H:i:s'),
            'created_at'=>$now,'updated_at'=>$now,
        ]);
        return (int)$this->connection->lastInsertId();
    }
    public function updateStatus(int $shopId,int $id,string $status): void {
        $this->connection->update(_DB_PREFIX_.'pslms_enrolment',['status'=>$status,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_enrolment'=>$id]);
    }
    public function listForCustomer(int $shopId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? AND customer_id=? ORDER BY created_at DESC',[$shopId,$customerId]);
        return array_map(fn(array $r):Enrolment=>$this->hydrate($r),$rows);
    }
    public function listByShop(int $shopId,int $limit=200): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_enrolment WHERE id_shop=? ORDER BY created_at DESC LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        return array_map(fn(array $r):Enrolment=>$this->hydrate($r),$rows);
    }
    public function listExpiredActive(\DateTimeImmutable $now,int $limit=500): array {
        $rows=$this->connection->fetchAllAssociative("SELECT * FROM "._DB_PREFIX_."pslms_enrolment WHERE status='active' AND ends_at IS NOT NULL AND ends_at < ? ORDER BY ends_at LIMIT ".max(1,min(1000,$limit)),[$now->format('Y-m-d H:i:s')]);
        return array_map(fn(array $r):Enrolment=>$this->hydrate($r),$rows);
    }
    public function findActive(int $shopId,int $courseId,int $customerId): ?Enrolment {
        $row=$this->connection->fetchAssociative("SELECT * FROM "._DB_PREFIX_."pslms_enrolment WHERE id_shop=? AND course_id=? AND customer_id=? AND status='active' ORDER BY created_at DESC",[$shopId,$courseId,$customerId]);
        return $row===false?null:$this->hydrate($row);
    }
    private function hydrate(array $r): Enrolment {
        return new Enrolment((int)$r['id_shop'],(int)$r['course_id'],(int)$r['customer_id'],(string)$r['method'],(string)$r['status'],(string)$r['source_type'],(string)$r['source_id'],isset($r['order_id'])?(int)$r['order_id']:null,isset($r['order_detail_id'])?(int)$r['order_detail_id']:null,!empty($r['starts_at'])?new \DateTimeImmutable((string)$r['starts_at']):null,!empty($r['ends_at'])?new \DateTimeImmutable((string)$r['ends_at']):null,(int)$r['id_pslms_enrolment']);
    }
}
