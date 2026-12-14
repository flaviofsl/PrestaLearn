<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
use Doctrine\DBAL\Connection;
/** Relatorios analiticos, privacidade, backup de curso, lixeira e importacao em massa. */
final class AdminToolsService {
    private readonly string $prefix;
    public function __construct(private readonly Connection $connection) {
        $this->prefix=defined('_DB_PREFIX_')?(string)_DB_PREFIX_:'ps_';
    }
    public function analytics(int $shopId): array {
        return [
            'enrolments_by_status'=>$this->groupCount('pslms_enrolment','status',$shopId),
            'quiz_attempts_by_status'=>$this->groupCount('pslms_quiz_attempt','status',$shopId),
            'notifications_by_status'=>$this->groupCount('pslms_notification','status',$shopId),
            'activity_completions'=>$this->count('pslms_activity_completion',$shopId),
            'course_completions'=>$this->count('pslms_course_completion',$shopId),
            'certificates_issued'=>$this->count('pslms_certificate',$shopId),
            'files_pending_scan'=>$this->countWhere('pslms_file',$shopId,"scan_status='pending'"),
            'outbox_pending'=>$this->countWhere('pslms_outbox_event',$shopId,'processed_at IS NULL'),
            'recent_audit'=>$this->safeFetch("SELECT action, entity_type, created_at FROM `{$this->prefix}pslms_audit_log` WHERE id_shop=:shop ORDER BY id_pslms_audit_log DESC LIMIT 20",['shop'=>$shopId]),
        ];
    }
    /** Exportacao de dados do aluno para privacidade/LGPD, sem segredo nem caminho fisico. */
    public function exportCustomerData(int $shopId,int $customerId): array {
        $tables=[
            'profile'=>'pslms_identity_profile','roles'=>'pslms_identity_role','enrolments'=>'pslms_enrolment',
            'activity_completions'=>'pslms_activity_completion','grades'=>'pslms_grade_grade',
            'quiz_attempts'=>'pslms_quiz_attempt','certificates'=>'pslms_certificate',
            'notifications'=>'pslms_notification','internal_messages'=>'pslms_internal_message',
            'media_progress'=>'pslms_media_progress','badge_awards'=>'pslms_badge_award',
            'competency_ratings'=>'pslms_competency_rating',
        ];
        $export=['shop_id'=>$shopId,'customer_id'=>$customerId,'exported_at'=>gmdate('c'),'data'=>[]];
        foreach ($tables as $key=>$table) {
            $export['data'][$key]=$this->safeFetch("SELECT * FROM `{$this->prefix}{$table}` WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]);
        }
        return $export;
    }
    /** Anonimiza dado pessoal do LMS mantendo registro academico agregado. */
    public function anonymizeCustomer(int $shopId,int $customerId): array {
        $result=[];
        $result['profile']=$this->safeExecute("UPDATE `{$this->prefix}pslms_identity_profile` SET display_name='Anonymized', bio=NULL, avatar_url=NULL WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]);
        $result['messages']=$this->safeExecute("UPDATE `{$this->prefix}pslms_internal_message` SET subject='Anonymized', body='' WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]);
        $result['notifications']=$this->safeExecute("UPDATE `{$this->prefix}pslms_notification` SET subject='Anonymized', body='' WHERE id_shop=:shop AND customer_id=:customer",['shop'=>$shopId,'customer'=>$customerId]);
        $this->audit($shopId,'privacy.anonymized',$customerId,$result);
        return $result;
    }
    /** Backup portavel de curso em JSON: estrutura, atividade, quiz e regra, sem aluno. */
    public function backupCourse(int $shopId,int $courseId): array {
        return [
            'format'=>'prestalearn-course-backup','version'=>1,'exported_at'=>gmdate('c'),
            'course'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_course` WHERE id_shop=:shop AND id_pslms_course=:course",['shop'=>$shopId,'course'=>$courseId])[0]??null,
            'sections'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_course_section` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'activities'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_activity` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'quizzes'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_quiz` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'questions'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_qbank_question` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'grade_categories'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_grade_category` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'grade_items'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_grade_item` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId]),
            'completion_rule'=>$this->safeFetch("SELECT * FROM `{$this->prefix}pslms_completion_rule` WHERE id_shop=:shop AND course_id=:course",['shop'=>$shopId,'course'=>$courseId])[0]??null,
        ];
    }
    /** Restaura backup de curso como curso novo arquivado, sem aluno nem matricula. */
    public function restoreCourse(int $shopId,array $backup): int {
        if (($backup['format']??'')!=='prestalearn-course-backup'||empty($backup['course'])) {
            throw new \InvalidArgumentException('Invalid course backup.');
        }
        $course=$backup['course'];
        $now=gmdate('Y-m-d H:i:s');
        $this->connection->insert($this->prefix.'pslms_course',[
            'id_shop'=>$shopId,'code'=>($course['code']??'course').'-restored-'.time(),
            'title'=>($course['title']??'Restored course').' (restored)',
            'slug'=>($course['slug']??'restored-course').'-'.time(),
            'summary'=>$course['summary']??null,'format'=>$course['format']??'topics',
            'visible'=>0,'start_at'=>$course['start_at']??null,'end_at'=>$course['end_at']??null,
            'workload_minutes'=>(int)($course['workload_minutes']??0),'access_days'=>(int)($course['access_days']??0),
            'created_at'=>$now,'updated_at'=>$now,
        ]);
        $newCourseId=(int)$this->connection->lastInsertId();
        foreach (($backup['sections']??[]) as $section) {
            $this->connection->insert($this->prefix.'pslms_course_section',[
                'id_shop'=>$shopId,'course_id'=>$newCourseId,'title'=>$section['title']??'Section',
                'summary'=>$section['summary']??null,'position'=>(int)($section['position']??0),
                'visible'=>(int)($section['visible']??1),'available_from'=>$section['available_from']??null,
            ]);
        }
        foreach (($backup['activities']??[]) as $activity) {
            $this->connection->insert($this->prefix.'pslms_activity',[
                'id_shop'=>$shopId,'course_id'=>$newCourseId,'section_id'=>0,'type'=>$activity['type']??'page',
                'title'=>$activity['title']??'Activity','summary'=>$activity['summary']??null,
                'content_json'=>$activity['content_json']??null,'position'=>(int)($activity['position']??0),
                'visible'=>0,'completion_mode'=>$activity['completion_mode']??'view','created_at'=>$now,'updated_at'=>$now,
            ]);
        }
        $this->audit($shopId,'course.restored',$newCourseId,['source_course_id'=>$course['id_pslms_course']??null]);
        return $newCourseId;
    }
    /** Lixeira: arquiva e restaura curso/atividade por visibilidade, sem apagar dado. */
    public function recycle(int $shopId,string $entity,int $id,bool $restore=false): int {
        $map=['course'=>['pslms_course','id_pslms_course','visible'],'activity'=>['pslms_activity','id_pslms_activity','visible']];
        if (!isset($map[$entity])) { throw new \InvalidArgumentException('Unsupported recycle entity.'); }
        [$table,$pk,$column]=$map[$entity];
        $count=$this->safeExecute("UPDATE `{$this->prefix}{$table}` SET `{$column}`=:visible WHERE id_shop=:shop AND `{$pk}`=:id",
            ['visible'=>$restore?1:0,'shop'=>$shopId,'id'=>$id]);
        $this->audit($shopId,$restore?'recycle.restored':'recycle.archived',$id,['entity'=>$entity]);
        return $count;
    }
    /** Importacao em massa de matricula CSV: customer_id,course_id */
    public function importEnrolmentsCsv(int $shopId,string $content): int {
        $lines=array_values(array_filter(array_map('trim',explode("\n",$content))));
        if ($lines===[]) { return 0; }
        $header=array_map('trim',str_getcsv(array_shift($lines)));
        $count=0; $now=gmdate('Y-m-d H:i:s');
        foreach ($lines as $line) {
            $row=array_combine($header,str_getcsv($line));
            if ($row===false) { continue; }
            $customerId=(int)($row['customer_id']??0); $courseId=(int)($row['course_id']??0);
            if ($customerId<=0||$courseId<=0) { continue; }
            $count+=$this->safeExecute(
                "INSERT IGNORE INTO `{$this->prefix}pslms_enrolment` (id_shop,course_id,customer_id,method,status,source_type,source_id,starts_at,created_at,updated_at) VALUES (:shop,:course,:customer,'manual','active','bulk_import',:source,:now,:now,:now)",
                ['shop'=>$shopId,'course'=>$courseId,'customer'=>$customerId,'source'=>'csv-'.$courseId.'-'.$customerId,'now'=>$now]
            );
        }
        $this->audit($shopId,'bulk.enrolments_imported',null,['rows'=>$count]);
        return $count;
    }
    private function groupCount(string $table,string $column,int $shopId): array {
        return $this->safeFetch("SELECT `{$column}` AS label, COUNT(*) AS total FROM `{$this->prefix}{$table}` WHERE id_shop=:shop GROUP BY `{$column}`",['shop'=>$shopId]);
    }
    private function count(string $table,int $shopId): int {
        $row=$this->safeFetch("SELECT COUNT(*) AS total FROM `{$this->prefix}{$table}` WHERE id_shop=:shop",['shop'=>$shopId]);
        return (int)($row[0]['total']??0);
    }
    private function countWhere(string $table,int $shopId,string $where): int {
        $row=$this->safeFetch("SELECT COUNT(*) AS total FROM `{$this->prefix}{$table}` WHERE id_shop=:shop AND {$where}",['shop'=>$shopId]);
        return (int)($row[0]['total']??0);
    }
    private function safeFetch(string $sql,array $params): array {
        try { return $this->connection->fetchAllAssociative($sql,$params); }
        catch (\Doctrine\DBAL\Exception) { return []; }
    }
    private function safeExecute(string $sql,array $params): int {
        try { return $this->connection->executeStatement($sql,$params); }
        catch (\Doctrine\DBAL\Exception) { return 0; }
    }
    private function audit(int $shopId,string $action,?int $entityId,array $metadata): void {
        $this->safeExecute(
            "INSERT INTO `{$this->prefix}pslms_audit_log` (id_shop,actor_type,actor_id,action,entity_type,entity_id,metadata_json,created_at) VALUES (:shop,'employee',NULL,:action,'admin_tool',:entity,:metadata,:now)",
            ['shop'=>$shopId,'action'=>$action,'entity'=>$entityId,'metadata'=>json_encode($metadata,JSON_THROW_ON_ERROR),'now'=>gmdate('Y-m-d H:i:s')]
        );
    }
}
