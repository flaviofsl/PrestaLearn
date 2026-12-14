<?php
declare(strict_types=1);
namespace Pslms\Admin\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Admin\Domain\Port\AdminRepositoryInterface;
final class DoctrineAdminRepository implements AdminRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function dashboard(int $shopId): array {
        return [
            'courses'=>$this->countBy('pslms_course',$shopId,'visible'),
            'enrolments'=>$this->countBy('pslms_enrolment',$shopId,'status'),
            'enrolments_7d'=>$this->countWhere('pslms_enrolment',$shopId,'created_at>=DATE_SUB(NOW(),INTERVAL 7 DAY)'),
            'enrolments_30d'=>$this->countWhere('pslms_enrolment',$shopId,'created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)'),
            'activity_completed'=>$this->countWhere('pslms_activity_completion',$shopId,"status='completed'"),
            'quiz_attempts'=>$this->countBy('pslms_quiz_attempt',$shopId,'status'),
            'notifications'=>$this->countBy('pslms_notification',$shopId,'status'),
            'files_pending_scan'=>$this->countWhere('pslms_file',$shopId,"scan_status='pending'"),
            'packages'=>$this->countWhere('pslms_package',$shopId,'1=1'),
            'outbox_unprocessed'=>$this->countWhere('pslms_outbox_event',$shopId,'processed_at IS NULL'),
            'media_completed'=>$this->countWhere('pslms_media_progress',$shopId,'completed=1'),
        ];
    }
    public function search(int $shopId,string $term): array {
        $like='%'.$term.'%';
        $result=[];
        $result['students']=$this->rows("SELECT id_customer AS id,CONCAT(firstname,' ',lastname) AS label,email AS detail FROM "._DB_PREFIX_."customer WHERE CONCAT(firstname,' ',lastname) LIKE ? OR email LIKE ? OR id_customer=? LIMIT 20",[$like,$like,(int)$term]);
        $result['courses']=$this->shopRows('pslms_course',$shopId,"SELECT id_pslms_course AS id,title AS label,slug AS detail FROM %s WHERE id_shop=? AND (title LIKE ? OR slug LIKE ? OR id_pslms_course=?) LIMIT 20",[$shopId,$like,$like,(int)$term]);
        $result['enrolments']=$this->shopRows('pslms_enrolment',$shopId,"SELECT id_pslms_enrolment AS id,CONCAT('Course ',course_id,' / customer ',customer_id) AS label,status AS detail FROM %s WHERE id_shop=? AND (id_pslms_enrolment=? OR customer_id=? OR source_id=?) LIMIT 20",[$shopId,(int)$term,(int)$term,(int)$term]);
        $result['activities']=$this->shopRows('pslms_activity',$shopId,"SELECT id_pslms_activity AS id,title AS label,type AS detail FROM %s WHERE id_shop=? AND title LIKE ? LIMIT 20",[$shopId,$like]);
        $result['files']=$this->shopRows('pslms_file',$shopId,"SELECT id_pslms_file AS id,original_name AS label,scan_status AS detail FROM %s WHERE id_shop=? AND original_name LIKE ? LIMIT 20",[$shopId,$like]);
        $result['notifications']=$this->shopRows('pslms_notification',$shopId,"SELECT id_pslms_notification AS id,subject AS label,CONCAT(event_name,' / ',status) AS detail FROM %s WHERE id_shop=? AND (subject LIKE ? OR event_name LIKE ? OR customer_id=?) LIMIT 20",[$shopId,$like,$like,(int)$term]);
        return array_filter($result,fn(array $rows):bool=>$rows!==[]);
    }
    public function reportRows(int $shopId,string $report,?int $courseId,int $limit=1000): array {
        $limit=max(1,min(5000,$limit));
        $courseFilter=$courseId!==null&&$courseId>0?' AND course_id='.(int)$courseId:'';
        return match($report) {
            'enrolments'=>$this->reportTable('pslms_enrolment',"SELECT id_pslms_enrolment,course_id,customer_id,method,status,starts_at,ends_at,created_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY created_at DESC LIMIT {$limit}",[$shopId]),
            'progress'=>$this->reportTable('pslms_activity_completion',"SELECT course_id,customer_id,activity_id,status,completed_at,updated_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY updated_at DESC LIMIT {$limit}",[$shopId]),
            'grades'=>$this->reportTable('pslms_grade_grade',"SELECT course_id,customer_id,grade_item_id,grade,max_grade,feedback,overridden,updated_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY updated_at DESC LIMIT {$limit}",[$shopId]),
            'quizzes'=>$this->reportTable('pslms_quiz_attempt',"SELECT quiz_id,course_id,customer_id,status,percent,started_at,submitted_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY started_at DESC LIMIT {$limit}",[$shopId]),
            'communication'=>$this->reportTable('pslms_notification',"SELECT id_pslms_notification,customer_id,event_name,channel,status,attempts,last_error,created_at,sent_at FROM %s WHERE id_shop=? ORDER BY created_at DESC LIMIT {$limit}",[$shopId]),
            'media'=>$this->reportTable('pslms_media_progress',"SELECT media_id,course_id,customer_id,percent,completed,position_seconds,duration_seconds,updated_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY updated_at DESC LIMIT {$limit}",[$shopId]),
            'files'=>$this->reportTable('pslms_file',"SELECT id_pslms_file,course_id,original_name,mime_type,size_bytes,scan_status,created_at FROM %s WHERE id_shop=?{$courseFilter} ORDER BY created_at DESC LIMIT {$limit}",[$shopId]),
            'audit'=>$this->reportTable('pslms_audit_log',"SELECT id_pslms_audit_log,actor_type,actor_id,action,entity_type,entity_id,created_at FROM %s WHERE id_shop=? ORDER BY created_at DESC LIMIT {$limit}",[$shopId]),
            default=>throw new \InvalidArgumentException('Unknown report.'),
        };
    }
    public function health(int $shopId): array {
        $tables=['pslms_setting','pslms_course','pslms_enrolment','pslms_activity','pslms_grade_grade','pslms_quiz','pslms_file','pslms_notification','pslms_media_item'];
        $tableStatus=[];
        foreach ($tables as $table) { $tableStatus[$table]=$this->tableExists($table); }
        $storage=defined('_PS_ROOT_DIR_')?_PS_ROOT_DIR_.'/var/pslms_files':sys_get_temp_dir().'/pslms_files';
        return [
            'tables'=>$tableStatus,
            'storage_path'=>$storage,
            'storage_exists'=>is_dir($storage),
            'storage_writable'=>is_dir($storage)&&is_writable($storage),
            'whatsapp_webhook_configured'=>trim((string)getenv('PSLMS_WHATSAPP_WEBHOOK_URL'))!=='',
            'external_tool_secrets_in_activity_json'=>$this->externalSecretsPending($shopId),
            'outbox_unprocessed'=>$this->countWhere('pslms_outbox_event',$shopId,'processed_at IS NULL'),
        ];
    }
    public function expireEnrolments(int $shopId): int {
        if (!$this->tableExists('pslms_enrolment')) { return 0; }
        return $this->connection->executeStatement("UPDATE "._DB_PREFIX_."pslms_enrolment SET status='expired',updated_at=NOW() WHERE id_shop=? AND status='active' AND ends_at IS NOT NULL AND ends_at<NOW()",[$shopId]);
    }
    private function externalSecretsPending(int $shopId): ?int {
        if (!$this->tableExists('pslms_activity')) { return null; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."pslms_activity WHERE id_shop=? AND type IN ('lti','bigbluebuttonbn') AND content_json LIKE '%secret%'",[$shopId]);
    }
    private function countBy(string $table,int $shopId,string $column): ?array {
        if (!$this->tableExists($table)) { return null; }
        $rows=$this->connection->fetchAllAssociative("SELECT {$column} AS label,COUNT(*) AS total FROM "._DB_PREFIX_."{$table} WHERE id_shop=? GROUP BY {$column}",[$shopId]);
        $result=[]; foreach($rows as $row){$result[(string)$row['label']]=(int)$row['total'];}
        return $result;
    }
    private function countWhere(string $table,int $shopId,string $where): ?int {
        if (!$this->tableExists($table)) { return null; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."{$table} WHERE id_shop=? AND {$where}",[$shopId]);
    }
    private function rows(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); } catch (\Doctrine\DBAL\Exception) { return []; }
    }
    private function shopRows(string $table,int $shopId,string $sqlTemplate,array $params): array {
        if (!$this->tableExists($table)) { return []; }
        return $this->rows(sprintf($sqlTemplate,_DB_PREFIX_.$table),$params);
    }
    private function reportTable(string $table,string $sqlTemplate,array $params): array {
        if (!$this->tableExists($table)) { return [['module_missing'=>$table]]; }
        return $this->rows(sprintf($sqlTemplate,_DB_PREFIX_.$table),$params);
    }
    private function tableExists(string $table): bool {
        return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false;
    }
}
