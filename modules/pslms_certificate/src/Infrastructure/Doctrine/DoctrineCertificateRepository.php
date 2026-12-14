<?php
declare(strict_types=1);
namespace Pslms\Certificate\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Certificate\Domain\Certificate;
use Pslms\Certificate\Domain\CompletionRule;
use Pslms\Certificate\Domain\CompletionSnapshot;
use Pslms\Certificate\Domain\Port\CertificateRepositoryInterface;
final class DoctrineCertificateRepository implements CertificateRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveRule(CompletionRule $r): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_completion_rule (id_shop,course_id,activity_percent,min_grade_percent,min_days,manual_approval,student_can_complete,auto_issue,required_activity_ids_json,required_quiz_ids_json,required_media_ids_json,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE activity_percent=VALUES(activity_percent),min_grade_percent=VALUES(min_grade_percent),min_days=VALUES(min_days),manual_approval=VALUES(manual_approval),student_can_complete=VALUES(student_can_complete),auto_issue=VALUES(auto_issue),required_activity_ids_json=VALUES(required_activity_ids_json),required_quiz_ids_json=VALUES(required_quiz_ids_json),required_media_ids_json=VALUES(required_media_ids_json),updated_at=VALUES(updated_at)',
            [$r->shopId,$r->courseId,$r->activityPercent,$r->minGradePercent,$r->minDays,$r->manualApproval?1:0,$r->studentCanComplete?1:0,$r->autoIssue?1:0,json_encode($r->requiredActivityIds),json_encode($r->requiredQuizIds),json_encode($r->requiredMediaIds),$now,$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findRule(int $shopId,int $courseId): CompletionRule {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_completion_rule WHERE id_shop=? AND course_id=?',[$shopId,$courseId]);
        if ($row===false) { return new CompletionRule($shopId,$courseId); }
        return new CompletionRule($shopId,$courseId,(float)$row['activity_percent'],$row['min_grade_percent']!==null?(float)$row['min_grade_percent']:null,(int)$row['min_days'],(bool)$row['manual_approval'],(bool)$row['student_can_complete'],(bool)$row['auto_issue'],$this->ids($row['required_activity_ids_json']??null),$this->ids($row['required_quiz_ids_json']??null),$this->ids($row['required_media_ids_json']??null),(int)$row['id_pslms_completion_rule']);
    }
    public function snapshot(int $shopId,int $courseId,int $customerId,bool $manualApproved=false): CompletionSnapshot {
        $enrolment=$this->tableExists('pslms_enrolment')?$this->connection->fetchAssociative("SELECT id_pslms_enrolment,status,starts_at,created_at FROM "._DB_PREFIX_."pslms_enrolment WHERE id_shop=? AND course_id=? AND customer_id=? ORDER BY created_at DESC",[$shopId,$courseId,$customerId]):false;
        $active=$enrolment!==false&&$enrolment['status']==='active';
        $start=$enrolment!==false?($enrolment['starts_at']?:$enrolment['created_at']):null;
        $days=$start!==null?max(0,(int)(new \DateTimeImmutable((string)$start))->diff(new \DateTimeImmutable())->days):0;
        $completable=0; $completed=[];
        if ($this->tableExists('pslms_activity')) {
            $completable=(int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."pslms_activity WHERE id_shop=? AND course_id=? AND visible=1 AND completion_mode<>'none'",[$shopId,$courseId]);
        }
        if ($this->tableExists('pslms_activity_completion')) {
            $completed=array_map('intval',$this->connection->fetchFirstColumn("SELECT activity_id FROM "._DB_PREFIX_."pslms_activity_completion WHERE id_shop=? AND course_id=? AND customer_id=? AND status='completed'",[$shopId,$courseId,$customerId]));
        }
        $passedQuiz=($this->tableExists('pslms_quiz_attempt')&&$this->tableExists('pslms_quiz'))?array_map('intval',$this->connection->fetchFirstColumn("SELECT DISTINCT a.quiz_id FROM "._DB_PREFIX_."pslms_quiz_attempt a JOIN "._DB_PREFIX_."pslms_quiz q ON q.id_pslms_quiz=a.quiz_id AND q.id_shop=a.id_shop WHERE a.id_shop=? AND a.course_id=? AND a.customer_id=? AND a.status='graded' AND a.percent>=q.pass_percent",[$shopId,$courseId,$customerId])):[];
        $completedMedia=$this->tableExists('pslms_media_progress')?array_map('intval',$this->connection->fetchFirstColumn("SELECT media_id FROM "._DB_PREFIX_."pslms_media_progress WHERE id_shop=? AND course_id=? AND customer_id=? AND completed=1",[$shopId,$courseId,$customerId])):[];
        return new CompletionSnapshot($shopId,$courseId,$customerId,$enrolment!==false?(int)$enrolment['id_pslms_enrolment']:null,$active,$completable,$completed,$this->gradePercent($shopId,$courseId,$customerId),$passedQuiz,$completedMedia,$days,$manualApproved);
    }
    public function saveCompletion(int $shopId,int $courseId,int $customerId,?int $enrolmentId,float $activityPercent,?float $gradePercent,array $rule,string $origin): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_course_completion (id_shop,course_id,customer_id,enrolment_id,completed_at,activity_percent,grade_percent,rule_json,origin,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE activity_percent=VALUES(activity_percent),grade_percent=VALUES(grade_percent),updated_at=VALUES(updated_at)',
            [$shopId,$courseId,$customerId,$enrolmentId,$now,$activityPercent,$gradePercent,json_encode($rule,JSON_THROW_ON_ERROR),$origin,$now,$now]);
        return $this->findCompletionId($shopId,$courseId,$customerId) ?? (int)$this->connection->lastInsertId();
    }
    public function findCompletionId(int $shopId,int $courseId,int $customerId): ?int {
        $id=$this->connection->fetchOne('SELECT id_pslms_course_completion FROM '._DB_PREFIX_.'pslms_course_completion WHERE id_shop=? AND course_id=? AND customer_id=?',[$shopId,$courseId,$customerId]);
        return $id===false?null:(int)$id;
    }
    public function completions(int $shopId,?int $courseId=null): array {
        $where='id_shop=?'; $params=[$shopId];
        if ($courseId!==null&&$courseId>0) { $where.=' AND course_id=?'; $params[]=$courseId; }
        return $this->connection->fetchAllAssociative("SELECT * FROM "._DB_PREFIX_."pslms_course_completion WHERE {$where} ORDER BY completed_at DESC LIMIT 500",$params);
    }
    public function activeStudentIds(int $shopId,int $courseId): array {
        if (!$this->tableExists('pslms_enrolment')) { return []; }
        return array_map('intval',$this->connection->fetchFirstColumn("SELECT DISTINCT customer_id FROM "._DB_PREFIX_."pslms_enrolment WHERE id_shop=? AND course_id=? AND status='active'",[$shopId,$courseId]));
    }
    public function saveTemplate(int $shopId,?int $courseId,string $name,string $html): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $clean=preg_replace('/<script\b[^>]*>.*?<\/script>/is','',$html) ?? $html;
        $this->connection->insert(_DB_PREFIX_.'pslms_certificate_template',['id_shop'=>$shopId,'course_id'=>$courseId,'name'=>$name,'html'=>$clean,'version'=>1,'active'=>1,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findTemplate(int $shopId,int $courseId): ?array {
        $row=$this->connection->fetchAssociative('SELECT id_pslms_certificate_template,html,version FROM '._DB_PREFIX_.'pslms_certificate_template WHERE id_shop=? AND active=1 AND (course_id=? OR course_id IS NULL) ORDER BY course_id DESC,id_pslms_certificate_template DESC',[$shopId,$courseId]);
        return $row===false?null:['id'=>(int)$row['id_pslms_certificate_template'],'html'=>(string)$row['html'],'version'=>(int)$row['version']];
    }
    public function issue(Certificate $c): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->insert(_DB_PREFIX_.'pslms_certificate',['id_shop'=>$c->shopId,'course_id'=>$c->courseId,'customer_id'=>$c->customerId,'completion_id'=>$c->completionId,'public_code'=>$c->publicCode,'student_name'=>$c->studentName,'course_title'=>$c->courseTitle,'workload_minutes'=>$c->workloadMinutes,'completed_at'=>$c->completedAt,'issued_at'=>$c->issuedAt,'grade_percent'=>$c->gradePercent,'template_id'=>$c->templateId,'template_version'=>$c->templateVersion,'status'=>$c->status,'created_at'=>$now,'updated_at'=>$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function findCertificate(int $shopId,int $certificateId): ?Certificate {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_certificate WHERE id_shop=? AND id_pslms_certificate=?',[$shopId,$certificateId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function findByCode(string $code): ?Certificate {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_certificate WHERE public_code=?',[strtoupper(trim($code))]);
        return $row===false?null:$this->hydrate($row);
    }
    public function findIssuedForCompletion(int $shopId,int $completionId): ?Certificate {
        $row=$this->connection->fetchAssociative("SELECT * FROM "._DB_PREFIX_."pslms_certificate WHERE id_shop=? AND completion_id=? AND status='issued' ORDER BY issued_at DESC",[$shopId,$completionId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function certificatesForStudent(int $shopId,int $customerId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_certificate WHERE id_shop=? AND customer_id=? ORDER BY issued_at DESC',[$shopId,$customerId]);
        return array_map(fn(array $r):Certificate=>$this->hydrate($r),$rows);
    }
    public function certificates(int $shopId,?int $courseId=null): array {
        $where='id_shop=?'; $params=[$shopId];
        if ($courseId!==null&&$courseId>0) { $where.=' AND course_id=?'; $params[]=$courseId; }
        $rows=$this->connection->fetchAllAssociative("SELECT * FROM "._DB_PREFIX_."pslms_certificate WHERE {$where} ORDER BY issued_at DESC LIMIT 500",$params);
        return array_map(fn(array $r):Certificate=>$this->hydrate($r),$rows);
    }
    public function revoke(int $shopId,int $certificateId,string $reason): void {
        $this->connection->update(_DB_PREFIX_.'pslms_certificate',['status'=>'revoked','revoke_reason'=>$reason,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_certificate'=>$certificateId]);
    }
    public function markReplaced(int $shopId,int $certificateId,int $newCertificateId): void {
        $this->connection->update(_DB_PREFIX_.'pslms_certificate',['status'=>'replaced','replaced_by_id'=>$newCertificateId,'updated_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_certificate'=>$certificateId]);
    }
    public function courseInfo(int $shopId,int $courseId): ?array {
        if (!$this->tableExists('pslms_course')) { return null; }
        $row=$this->connection->fetchAssociative('SELECT title,workload_minutes,slug FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND id_pslms_course=?',[$shopId,$courseId]);
        return $row===false?null:['title'=>(string)$row['title'],'workload_minutes'=>$row['workload_minutes']!==null?(int)$row['workload_minutes']:null,'slug'=>(string)$row['slug']];
    }
    public function courseIdBySlug(int $shopId,string $slug): ?int {
        if (!$this->tableExists('pslms_course')) { return null; }
        $id=$this->connection->fetchOne('SELECT id_pslms_course FROM '._DB_PREFIX_.'pslms_course WHERE id_shop=? AND slug=?',[$shopId,$slug]);
        return $id===false?null:(int)$id;
    }
    public function studentName(int $customerId): string {
        $row=$this->connection->fetchAssociative('SELECT firstname,lastname FROM '._DB_PREFIX_.'customer WHERE id_customer=?',[$customerId]);
        return $row===false?'Student':trim((string)$row['firstname'].' '.(string)$row['lastname']);
    }
    public function canReview(int $shopId,int $courseId,int $customerId): bool {
        if (!$this->tableExists('pslms_identity_role')) { return false; }
        return (int)$this->connection->fetchOne("SELECT COUNT(*) FROM "._DB_PREFIX_."pslms_identity_role WHERE id_shop=? AND customer_id=? AND role IN ('teacher','manager') AND (course_id=? OR course_id=0)",[$shopId,$customerId,$courseId])>0;
    }
    private function gradePercent(int $shopId,int $courseId,int $customerId): ?float {
        if (!$this->tableExists('pslms_grade_item')||!$this->tableExists('pslms_grade_grade')) { return null; }
        $items=$this->connection->fetchAllAssociative('SELECT id_pslms_grade_item,category_id,max_grade,weight FROM '._DB_PREFIX_.'pslms_grade_item WHERE id_shop=? AND course_id=? AND visible=1',[$shopId,$courseId]);
        if ($items===[]) { return null; }
        $grades=[];
        foreach ($this->connection->fetchAllAssociative('SELECT item_id,grade FROM '._DB_PREFIX_.'pslms_grade_grade WHERE id_shop=? AND course_id=? AND customer_id=?',[$shopId,$courseId,$customerId]) as $row) {
            $grades[(int)$row['item_id']]=(float)$row['grade'];
        }
        $categories=[];
        if ($this->tableExists('pslms_grade_category')) {
            foreach ($this->connection->fetchAllAssociative('SELECT id_pslms_grade_category,aggregation,weight FROM '._DB_PREFIX_.'pslms_grade_category WHERE id_shop=? AND course_id=?',[$shopId,$courseId]) as $row) {
                $categories[(int)$row['id_pslms_grade_category']]=['aggregation'=>(string)$row['aggregation'],'weight'=>(float)$row['weight']];
            }
        }
        $byCategory=[];
        foreach ($items as $item) { $byCategory[(int)$item['category_id']][]=$item; }
        $weighted=0.0; $weightSum=0.0;
        foreach ($byCategory as $categoryId=>$categoryItems) {
            $aggregation=$categories[$categoryId]['aggregation']??'weighted_mean';
            $categoryWeight=$categories[$categoryId]['weight']??1.0;
            $rows=array_values(array_filter($categoryItems,fn(array $i):bool=>isset($grades[(int)$i['id_pslms_grade_item']])));
            if ($rows===[]) { continue; }
            if ($aggregation==='sum') {
                $gradeSum=0.0;$maxSum=0.0;
                foreach($rows as $i){$gradeSum+=$grades[(int)$i['id_pslms_grade_item']];$maxSum+=(float)$i['max_grade'];}
                $percent=$maxSum>0?($gradeSum/$maxSum)*100:null;
            } elseif ($aggregation==='weighted_mean') {
                $sum=0.0;$weights=0.0;
                foreach($rows as $i){$w=(float)$i['weight']>0?(float)$i['weight']:1.0;$sum+=(($grades[(int)$i['id_pslms_grade_item']]/max(1.0,(float)$i['max_grade']))*100)*$w;$weights+=$w;}
                $percent=$weights>0?$sum/$weights:null;
            } else {
                $sum=0.0; foreach($rows as $i){$sum+=($grades[(int)$i['id_pslms_grade_item']]/max(1.0,(float)$i['max_grade']))*100;}
                $percent=$sum/count($rows);
            }
            if ($percent!==null) { $w=$categoryWeight>0?$categoryWeight:1.0; $weighted+=$percent*$w; $weightSum+=$w; }
        }
        return $weightSum>0?round($weighted/$weightSum,4):null;
    }
    private function ids(mixed $json): array {
        $values=json_decode((string)($json??'[]'),true);
        return is_array($values)?array_map('intval',$values):[];
    }
    private function tableExists(string $table): bool { return $this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_.$table."'")!==false; }
    private function hydrate(array $r): Certificate {
        return new Certificate((int)$r['id_shop'],(int)$r['course_id'],(int)$r['customer_id'],(int)$r['completion_id'],(string)$r['public_code'],(string)$r['student_name'],(string)$r['course_title'],$r['workload_minutes']!==null?(int)$r['workload_minutes']:null,(string)$r['completed_at'],(string)$r['issued_at'],$r['grade_percent']!==null?(float)$r['grade_percent']:null,$r['template_id']!==null?(int)$r['template_id']:null,(int)$r['template_version'],(string)$r['status'],(string)($r['revoke_reason']??''),$r['replaced_by_id']!==null?(int)$r['replaced_by_id']:null,(int)$r['id_pslms_certificate']);
    }
}
