<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Activities\Domain\AssignSubmission;
use Pslms\Activities\Domain\DataEntry;
use Pslms\Activities\Domain\WikiPage;
use Pslms\Activities\Domain\WorkshopAssessment;
use Pslms\Activities\Domain\WorkshopSubmission;
use Pslms\Activities\Domain\Port\Wave3RepositoryInterface;
final class DoctrineWave3Repository implements Wave3RepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveAssignSubmission(AssignSubmission $s,bool $allowResubmit): int {
        $existing=$this->findAssignSubmission($s->shopId,$s->activityId,$s->customerId);
        if ($existing!==null && (!$allowResubmit || $existing->status==='graded')) { throw new \DomainException('Assignment already submitted or graded.'); }
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_assign_submission (id_shop,activity_id,course_id,customer_id,submission_text,file_url,file_id,status,submitted_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE submission_text=VALUES(submission_text),file_url=VALUES(file_url),file_id=VALUES(file_id),status=\'submitted\',submitted_at=VALUES(submitted_at),updated_at=VALUES(updated_at)',[$s->shopId,$s->activityId,$s->courseId,$s->customerId,$s->text,$s->fileUrl,$s->fileId,'submitted',$now,$now]);
        return $existing?->id ?? (int)$this->connection->lastInsertId();
    }
    public function findAssignSubmission(int $shopId,int $activityId,int $customerId): ?AssignSubmission {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_assign_submission WHERE id_shop=? AND activity_id=? AND customer_id=?',[$shopId,$activityId,$customerId]);
        return $row===false?null:$this->hydrateAssign($row);
    }
    public function assignSubmissions(int $shopId,int $activityId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_assign_submission WHERE id_shop=? AND activity_id=? ORDER BY submitted_at',[$shopId,$activityId]);
        return array_map(fn(array $r):AssignSubmission=>$this->hydrateAssign($r),$rows);
    }
    public function gradeAssignSubmission(int $shopId,int $submissionId,float $grade,string $feedback,?int $gradedBy): void {
        $this->connection->update(_DB_PREFIX_.'pslms_assign_submission',['grade'=>$grade,'feedback'=>$feedback,'status'=>'graded','graded_by'=>$gradedBy,'graded_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')],['id_shop'=>$shopId,'id_pslms_assign_submission'=>$submissionId]);
    }
    public function saveWorkshopSubmission(WorkshopSubmission $s): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_workshop_submission (id_shop,activity_id,course_id,customer_id,title,content,file_url,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),content=VALUES(content),file_url=VALUES(file_url),updated_at=VALUES(updated_at)',[$s->shopId,$s->activityId,$s->courseId,$s->customerId,$s->title,$s->content,$s->fileUrl,$now,$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function workshopSubmissions(int $shopId,int $activityId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_workshop_submission WHERE id_shop=? AND activity_id=? ORDER BY created_at',[$shopId,$activityId]);
        return array_map(fn(array $r):WorkshopSubmission=>$this->hydrateWorkshopSubmission($r),$rows);
    }
    public function findWorkshopSubmission(int $shopId,int $submissionId): ?WorkshopSubmission {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_workshop_submission WHERE id_shop=? AND id_pslms_workshop_submission=?',[$shopId,$submissionId]);
        return $row===false?null:$this->hydrateWorkshopSubmission($row);
    }
    public function saveWorkshopAssessment(WorkshopAssessment $a): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement('INSERT INTO '._DB_PREFIX_.'pslms_workshop_assessment (id_shop,activity_id,submission_id,reviewer_id,grade,feedback,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE grade=VALUES(grade),feedback=VALUES(feedback),updated_at=VALUES(updated_at)',[$a->shopId,$a->activityId,$a->submissionId,$a->reviewerId,$a->grade,$a->feedback,$now,$now]);
        return (int)$this->connection->lastInsertId();
    }
    public function workshopAssessments(int $shopId,int $activityId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_workshop_assessment WHERE id_shop=? AND activity_id=? ORDER BY created_at',[$shopId,$activityId]);
        return array_map(fn(array $r):WorkshopAssessment=>new WorkshopAssessment((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['submission_id'],(int)$r['reviewer_id'],(float)$r['grade'],(string)($r['feedback']??''),(int)$r['id_pslms_workshop_assessment']),$rows);
    }
    public function saveWikiPage(WikiPage $page,int $customerId): int {
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $existing=$this->connection->fetchAssociative('SELECT id_pslms_wiki_page,version FROM '._DB_PREFIX_.'pslms_wiki_page WHERE id_shop=? AND activity_id=? AND title=?',[$page->shopId,$page->activityId,$page->title]);
        if ($existing===false) {
            $this->connection->insert(_DB_PREFIX_.'pslms_wiki_page',['id_shop'=>$page->shopId,'activity_id'=>$page->activityId,'course_id'=>$page->courseId,'title'=>$page->title,'content'=>$page->content,'version'=>1,'created_at'=>$now,'updated_at'=>$now]);
            $pageId=(int)$this->connection->lastInsertId(); $version=1;
        } else {
            $pageId=(int)$existing['id_pslms_wiki_page']; $version=(int)$existing['version']+1;
            $this->connection->update(_DB_PREFIX_.'pslms_wiki_page',['content'=>$page->content,'version'=>$version,'updated_at'=>$now],['id_pslms_wiki_page'=>$pageId]);
        }
        $this->connection->insert(_DB_PREFIX_.'pslms_wiki_revision',['id_shop'=>$page->shopId,'page_id'=>$pageId,'customer_id'=>$customerId,'version'=>$version,'content'=>$page->content,'created_at'=>$now]);
        return $pageId;
    }
    public function wikiPages(int $shopId,int $activityId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_wiki_page WHERE id_shop=? AND activity_id=? ORDER BY title',[$shopId,$activityId]);
        return array_map(fn(array $r):WikiPage=>new WikiPage((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(string)$r['title'],(string)$r['content'],(int)$r['version'],(int)$r['id_pslms_wiki_page']),$rows);
    }
    public function wikiRevisions(int $shopId,int $pageId): array {
        $rows=$this->connection->fetchAllAssociative('SELECT version,customer_id,content,created_at FROM '._DB_PREFIX_.'pslms_wiki_revision WHERE id_shop=? AND page_id=? ORDER BY version DESC',[$shopId,$pageId]);
        return array_map(fn(array $r):array=>['version'=>(int)$r['version'],'customer_id'=>(int)$r['customer_id'],'content'=>(string)$r['content'],'created_at'=>(string)$r['created_at']],$rows);
    }
    public function saveDataEntry(DataEntry $e): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_data_entry',['id_shop'=>$e->shopId,'activity_id'=>$e->activityId,'course_id'=>$e->courseId,'customer_id'=>$e->customerId,'values_json'=>json_encode($e->values,JSON_THROW_ON_ERROR),'approved'=>$e->approved?1:0,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function dataEntries(int $shopId,int $activityId,bool $onlyApproved=true): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_data_entry WHERE id_shop=? AND activity_id=?'.($onlyApproved?' AND approved=1':'').' ORDER BY created_at DESC',[$shopId,$activityId]);
        return array_map(function(array $r):DataEntry{$values=json_decode((string)$r['values_json'],true);return new DataEntry((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(int)$r['customer_id'],is_array($values)?$values:[],(bool)$r['approved'],(int)$r['id_pslms_data_entry']);},$rows);
    }
    private function hydrateAssign(array $r): AssignSubmission { return new AssignSubmission((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(int)$r['customer_id'],(string)($r['submission_text']??''),(string)($r['file_url']??''),(string)$r['status'],isset($r['grade'])?(float)$r['grade']:null,(string)($r['feedback']??''),isset($r['file_id'])?(int)$r['file_id']:null,(int)$r['id_pslms_assign_submission']); }
    private function hydrateWorkshopSubmission(array $r): WorkshopSubmission { return new WorkshopSubmission((int)$r['id_shop'],(int)$r['activity_id'],(int)$r['course_id'],(int)$r['customer_id'],(string)$r['title'],(string)($r['content']??''),(string)($r['file_url']??''),(int)$r['id_pslms_workshop_submission']); }
}
