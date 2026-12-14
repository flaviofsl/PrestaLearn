<?php
declare(strict_types=1);
namespace Pslms\Core\Domain;
use Doctrine\DBAL\Connection;
/** Blocos do Moodle como widget de dados para tema/Twig, sem 40 modulos. */
final class WidgetService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function dashboard(int $shopId,int $customerId): array {
        return [
            'my_courses'=>$this->safe("SELECT c.id_pslms_course AS id,c.title,c.slug FROM `{$this->prefix}pslms_course` c JOIN `{$this->prefix}pslms_enrolment` e ON e.id_shop=c.id_shop AND e.course_id=c.id_pslms_course AND e.customer_id=:customer AND e.status='active' WHERE c.id_shop=:shop ORDER BY c.title",['shop'=>$shopId,'customer'=>$customerId]),
            'upcoming_events'=>$this->safe("SELECT title,starts_at FROM `{$this->prefix}pslms_calendar_event` WHERE id_shop=:shop AND starts_at>=:now ORDER BY starts_at LIMIT 5",['shop'=>$shopId,'now'=>gmdate('Y-m-d H:i:s')]),
            'recent_activity'=>$this->safe("SELECT activity_id,completed_at FROM `{$this->prefix}pslms_activity_completion` WHERE id_shop=:shop AND customer_id=:customer AND completed_at IS NOT NULL ORDER BY completed_at DESC LIMIT 5",['shop'=>$shopId,'customer'=>$customerId]),
            'badges'=>$this->safe("SELECT b.title,a.awarded_at FROM `{$this->prefix}pslms_badge_award` a JOIN `{$this->prefix}pslms_badge` b ON b.id_shop=a.id_shop AND b.id_pslms_badge=a.badge_id WHERE a.id_shop=:shop AND a.customer_id=:customer ORDER BY a.awarded_at DESC",['shop'=>$shopId,'customer'=>$customerId]),
            'certificates'=>$this->safe("SELECT id_pslms_certificate AS id,course_title,public_code FROM `{$this->prefix}pslms_certificate` WHERE id_shop=:shop AND customer_id=:customer AND status='issued'",['shop'=>$shopId,'customer'=>$customerId]),
            'unread_messages'=>$this->safe("SELECT COUNT(*) AS total FROM `{$this->prefix}pslms_internal_message` WHERE id_shop=:shop AND customer_id=:customer AND read_at IS NULL",['shop'=>$shopId,'customer'=>$customerId]),
            'timeline'=>$this->safe("SELECT title,starts_at FROM `{$this->prefix}pslms_calendar_event` WHERE id_shop=:shop ORDER BY starts_at DESC LIMIT 10",['shop'=>$shopId]),
        ];
    }
    public function htmlBlock(string $html): string {
        return (new Text\TextFilterPipeline())->filter($html);
    }
    public function randomGlossaryEntry(int $shopId,int $courseId): ?array {
        $rows=$this->safe("SELECT * FROM `{$this->prefix}pslms_glossary_entry` WHERE id_shop=:shop AND course_id=:course AND approved=1 ORDER BY RAND() LIMIT 1",['shop'=>$shopId,'course'=>$courseId]);
        return $rows[0]??null;
    }
    private function safe(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); }
        catch (\Doctrine\DBAL\Exception) { return []; }
    }
}
