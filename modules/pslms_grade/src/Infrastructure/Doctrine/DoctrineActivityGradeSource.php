<?php
declare(strict_types=1);
namespace Pslms\Grade\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Grade\Domain\Port\ActivityGradeSourceInterface;
final class DoctrineActivityGradeSource implements ActivityGradeSourceInterface {
    public function __construct(private readonly Connection $connection) {}
    public function gradedActivities(int $shopId): array {
        $rows=[];
        if ($this->tableExists('pslms_assign_submission') && $this->tableExists('pslms_activity')) {
            $assign=$this->connection->fetchAllAssociative(
                'SELECT a.id_pslms_activity activity_id,a.course_id,a.title,a.content_json,s.customer_id,s.grade,s.feedback FROM '._DB_PREFIX_.'pslms_assign_submission s JOIN '._DB_PREFIX_.'pslms_activity a ON a.id_pslms_activity=s.activity_id AND a.id_shop=s.id_shop WHERE s.id_shop=? AND s.status=\'graded\' AND s.grade IS NOT NULL',
                [$shopId]
            );
            foreach ($assign as $r) {
                $content=json_decode((string)($r['content_json']??'{}'),true);
                $rows[]=['activity_id'=>(int)$r['activity_id'],'course_id'=>(int)$r['course_id'],'type'=>'assign','title'=>(string)$r['title'],'max_grade'=>(float)($content['max_grade']??100),'customer_id'=>(int)$r['customer_id'],'grade'=>(float)$r['grade'],'feedback'=>(string)($r['feedback']??'')];
            }
        }
        if ($this->tableExists('pslms_workshop_assessment') && $this->tableExists('pslms_workshop_submission') && $this->tableExists('pslms_activity')) {
            $workshop=$this->connection->fetchAllAssociative(
                'SELECT a.id_pslms_activity activity_id,a.course_id,a.title,a.content_json,ws.customer_id,AVG(wa.grade) grade FROM '._DB_PREFIX_.'pslms_workshop_assessment wa JOIN '._DB_PREFIX_.'pslms_workshop_submission ws ON ws.id_pslms_workshop_submission=wa.submission_id JOIN '._DB_PREFIX_.'pslms_activity a ON a.id_pslms_activity=wa.activity_id AND a.id_shop=wa.id_shop WHERE wa.id_shop=? GROUP BY a.id_pslms_activity,a.course_id,a.title,a.content_json,ws.customer_id',
                [$shopId]
            );
            foreach ($workshop as $r) {
                $content=json_decode((string)($r['content_json']??'{}'),true);
                $rows[]=['activity_id'=>(int)$r['activity_id'],'course_id'=>(int)$r['course_id'],'type'=>'workshop','title'=>(string)$r['title'],'max_grade'=>(float)($content['max_grade']??100),'customer_id'=>(int)$r['customer_id'],'grade'=>round((float)$r['grade'],2),'feedback'=>'Peer assessment average'];
            }
        }
        if ($this->tableExists('pslms_quiz_attempt') && $this->tableExists('pslms_quiz')) {
            $attempts=$this->connection->fetchAllAssociative(
                'SELECT q.id_pslms_quiz quiz_id,q.course_id,q.title,q.grade_method,a.customer_id,a.attempt_number,a.percent FROM '._DB_PREFIX_.'pslms_quiz_attempt a JOIN '._DB_PREFIX_.'pslms_quiz q ON q.id_pslms_quiz=a.quiz_id AND q.id_shop=a.id_shop WHERE a.id_shop=? AND a.status=\'graded\' ORDER BY a.quiz_id,a.customer_id,a.attempt_number',
                [$shopId]
            );
            $grouped=[];
            foreach ($attempts as $r) {
                $key=$r['quiz_id'].'-'.$r['customer_id'];
                $grouped[$key] ??= ['quiz_id'=>(int)$r['quiz_id'],'course_id'=>(int)$r['course_id'],'title'=>(string)$r['title'],'grade_method'=>(string)$r['grade_method'],'customer_id'=>(int)$r['customer_id'],'percents'=>[]];
                $grouped[$key]['percents'][]=(float)$r['percent'];
            }
            foreach ($grouped as $group) {
                $percents=$group['percents'];
                $percent=match($group['grade_method']) {
                    'latest'=>$percents[count($percents)-1],
                    'average'=>array_sum($percents)/count($percents),
                    default=>max($percents),
                };
                $rows[]=['activity_id'=>$group['quiz_id'],'course_id'=>$group['course_id'],'type'=>'quiz','title'=>$group['title'],'max_grade'=>100.0,'customer_id'=>$group['customer_id'],'grade'=>round($percent,2),'feedback'=>'Quiz '.$group['grade_method'].' percent'];
            }
        }
        return $rows;
    }
    private function tableExists(string $table): bool { return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false; }
}
