<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Communication\Domain\CommunicationService;
final class DeadlineReminderScanner {
    public function __construct(
        private readonly Connection $connection,
        private readonly CommunicationService $communication,
    ) {}
    /** Lembra assign com prazo nas proximas 48 horas, uma vez por aluno e atividade. */
    public function scan(int $shopId): int {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_activity'")===false) { return 0; }
        $rows=$this->connection->fetchAllAssociative(
            "SELECT a.id_pslms_activity,a.course_id,a.title,a.content_json,e.customer_id FROM "._DB_PREFIX_."pslms_activity a JOIN "._DB_PREFIX_."pslms_enrolment e ON e.course_id=a.course_id AND e.id_shop=a.id_shop AND e.status='active' WHERE a.id_shop=? AND a.type='assign' AND a.visible=1",
            [$shopId]
        );
        $now=new \DateTimeImmutable('now');
        $limit=$now->modify('+48 hours');
        $count=0;
        foreach ($rows as $row) {
            $content=json_decode((string)($row['content_json']??'{}'),true);
            if (empty($content['due_at'])) { continue; }
            $due=new \DateTimeImmutable((string)$content['due_at']);
            if ($due<$now||$due>$limit) { continue; }
            $ids=$this->communication->notify($shopId,(int)$row['customer_id'],'AssignDeadlineSoon',[
                'customer_name'=>'Aluno','activity_title'=>(string)$row['title'],'due_at'=>$due->format('d/m/Y H:i'),
            ],['email','internal'],'assign-deadline:'.$row['id_pslms_activity'].':'.$row['customer_id'].':'.$due->format('Y-m-d'));
            $count+=count($ids);
        }
        return $count;
    }
}
