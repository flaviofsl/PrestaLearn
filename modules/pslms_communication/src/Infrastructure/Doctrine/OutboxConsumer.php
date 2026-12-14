<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Communication\Domain\CommunicationService;
final class OutboxConsumer {
    public function __construct(
        private readonly Connection $connection,
        private readonly CommunicationService $communication,
    ) {}
    /** Consome eventos do pslms_core. Retorna quantos eventos viraram notificacao ou foram ignorados. */
    public function consume(int $shopId,int $limit=100): int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_outbox_event'")===false) { return 0; }
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_outbox_event WHERE id_shop=? AND processed_at IS NULL ORDER BY occurred_at LIMIT '.max(1,min(1000,$limit)),[$shopId]);
        $count=0;
        foreach ($rows as $row) {
            $payload=json_decode((string)$row['payload_json'],true);
            $payload=is_array($payload)?$payload:[];
            $customerId=(int)($payload['customer_id']??0);
            if ($customerId>0) {
                $variables=array_merge($payload,[
                    'customer_name'=>$this->customerName($customerId),
                    'course_title'=>$this->courseTitle($shopId,(int)($payload['course_id']??0)),
                ]);
                $this->communication->notify($shopId,$customerId,(string)$row['event_name'],$variables,['email','internal'],'outbox:'.$row['id_pslms_outbox_event']);
            }
            $this->connection->update(_DB_PREFIX_.'pslms_outbox_event',['processed_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_pslms_outbox_event'=>$row['id_pslms_outbox_event']]);
            $count++;
        }
        return $count;
    }
    private function customerName(int $customerId): string {
        $row=$this->connection->fetchAssociative('SELECT firstname,lastname FROM '._DB_PREFIX_.'customer WHERE id_customer=?',[$customerId]);
        return $row===false?'Aluno':trim((string)$row['firstname'].' '.(string)$row['lastname']);
    }
    private function courseTitle(int $shopId,int $courseId): string {
        if ($courseId<=0||$this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_course'")===false) { return ''; }
        return (string)($this->connection->fetchOne('SELECT title FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND id_pslms_course=?',[$shopId,$courseId]) ?: '');
    }
}
