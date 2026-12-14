<?php
declare(strict_types=1);
namespace Pslms\Core\Domain;
use Doctrine\DBAL\Connection;
/** Busca do aluno em curso matriculado, atividade, forum, glossario e midia. */
final class StudentSearchService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function search(int $shopId,int $customerId,string $query,int $limit=30): array {
        $query=trim($query);
        if (mb_strlen($query)<2) { return []; }
        $like='%'.$query.'%';
        $limit=max(1,min(100,$limit));
        $results=[];
        $sources=[
            ['course',"SELECT c.id_pslms_course AS id, c.title, c.slug AS detail FROM `{$this->prefix}pslms_course` c JOIN `{$this->prefix}pslms_enrolment` e ON e.id_shop=c.id_shop AND e.course_id=c.id_pslms_course AND e.customer_id=:customer AND e.status='active' WHERE c.id_shop=:shop AND c.title LIKE :like"],
            ['activity',"SELECT a.id_pslms_activity AS id, a.title, a.type AS detail FROM `{$this->prefix}pslms_activity` a JOIN `{$this->prefix}pslms_enrolment` e ON e.id_shop=a.id_shop AND e.course_id=a.course_id AND e.customer_id=:customer AND e.status='active' WHERE a.id_shop=:shop AND a.visible=1 AND (a.title LIKE :like OR a.summary LIKE :like)"],
            ['media',"SELECT m.id_pslms_media_item AS id, m.title, m.kind AS detail FROM `{$this->prefix}pslms_media_item` m JOIN `{$this->prefix}pslms_enrolment` e ON e.id_shop=m.id_shop AND e.course_id=m.course_id AND e.customer_id=:customer AND e.status='active' WHERE m.id_shop=:shop AND m.visible=1 AND m.title LIKE :like"],
        ];
        foreach ($sources as [$type,$sql]) {
            try {
                foreach ($this->connection->fetchAllAssociative($sql.' LIMIT '.$limit,['shop'=>$shopId,'customer'=>$customerId,'like'=>$like]) as $row) {
                    $results[]=['type'=>$type,'id'=>(int)$row['id'],'title'=>(string)$row['title'],'detail'=>(string)($row['detail']??'')];
                }
            } catch (\Throwable) {
                continue;
            }
        }
        return array_slice($results,0,$limit);
    }
}
