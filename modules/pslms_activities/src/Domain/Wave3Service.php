<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
use Pslms\Activities\Domain\Port\ActivityRepositoryInterface;
use Pslms\Activities\Domain\Port\Wave3RepositoryInterface;
final class Wave3Service {
    public function __construct(
        private readonly Wave3RepositoryInterface $repository,
        private readonly ?ActivityRepositoryInterface $activityRepository=null,
    ) {}
    public function submitAssignment(Activity $activity,int $customerId,string $text,string $fileUrl,?\DateTimeImmutable $now=null,?int $fileId=null): int {
        $this->assertType($activity,'assign');
        $now ??= new \DateTimeImmutable('now');
        if (!empty($activity->content['due_at']) && ($activity->content['late_policy']??'allow')==='reject' && $now>new \DateTimeImmutable((string)$activity->content['due_at'])) {
            throw new \DomainException('Assignment deadline has passed.');
        }
        if (!empty($activity->content['allow_text']) && empty($activity->content['allow_file_url']) && trim($text)==='') { throw new \DomainException('Assignment text is required.'); }
        if (!empty($activity->content['allow_file_url']) && empty($activity->content['allow_text']) && !preg_match('#^https?://#i',$fileUrl)) { throw new \DomainException('Assignment file URL is required.'); }
        if (trim($text)==='' && $fileId===null && !preg_match('#^https?://#i',$fileUrl)) { throw new \DomainException('Assignment submission is empty.'); }
        return $this->repository->saveAssignSubmission(
            new AssignSubmission($activity->shopId,$activity->id??0,$activity->courseId,$customerId,trim($text),trim($fileUrl),'submitted',null,'',$fileId),
            (bool)($activity->content['allow_resubmit']??true)
        );
    }
    public function gradeAssignment(Activity $activity,int $submissionId,float $grade,string $feedback,?int $gradedBy): void {
        $this->assertType($activity,'assign');
        $max=(float)($activity->content['max_grade']??100);
        if ($grade<0||$grade>$max) { throw new \DomainException('Grade is outside max_grade.'); }
        $this->repository->gradeAssignSubmission($activity->shopId,$submissionId,$grade,trim($feedback),$gradedBy);
    }
    public function submitWorkshop(Activity $activity,int $customerId,string $title,string $content,string $fileUrl): int {
        $this->assertType($activity,'workshop');
        if (($activity->content['phase']??'submission')!=='submission') { throw new \DomainException('Workshop is not in submission phase.'); }
        if (trim($content)==='' && !preg_match('#^https?://#i',$fileUrl)) { throw new \DomainException('Workshop submission is empty.'); }
        return $this->repository->saveWorkshopSubmission(new WorkshopSubmission($activity->shopId,$activity->id??0,$activity->courseId,$customerId,trim($title),trim($content),trim($fileUrl)));
    }
    public function assessWorkshop(Activity $activity,int $submissionId,int $reviewerId,float $grade,string $feedback): int {
        $this->assertType($activity,'workshop');
        if (($activity->content['phase']??'submission')!=='assessment') { throw new \DomainException('Workshop is not in assessment phase.'); }
        $submission=$this->repository->findWorkshopSubmission($activity->shopId,$submissionId);
        if ($submission===null||$submission->activityId!==$activity->id) { throw new \DomainException('Workshop submission not found.'); }
        if ($submission->customerId===$reviewerId) { throw new \DomainException('You cannot assess your own workshop submission.'); }
        $max=(float)($activity->content['max_grade']??100);
        if ($grade<0||$grade>$max) { throw new \DomainException('Grade is outside max_grade.'); }
        return $this->repository->saveWorkshopAssessment(new WorkshopAssessment($activity->shopId,$activity->id??0,$submissionId,$reviewerId,$grade,trim($feedback)));
    }
    public function setWorkshopPhase(Activity $activity,string $phase): void {
        $this->assertType($activity,'workshop');
        if (!in_array($phase,['setup','submission','assessment','closed'],true)) { throw new \DomainException('Invalid workshop phase.'); }
        if ($this->activityRepository===null) { throw new \DomainException('Activity repository is required to change phase.'); }
        $activity->content['phase']=$phase;
        $this->activityRepository->save($activity);
    }
    public function editWiki(Activity $activity,int $customerId,string $title,string $content): int {
        $this->assertType($activity,'wiki');
        if (trim($content)==='') { throw new \DomainException('Wiki content is required.'); }
        return $this->repository->saveWikiPage(new WikiPage($activity->shopId,$activity->id??0,$activity->courseId,trim($title),trim($content)),$customerId);
    }
    /** @param array<string,mixed> $values */
    public function addDataEntry(Activity $activity,int $customerId,array $values): int {
        $this->assertType($activity,'data');
        $clean=[];
        foreach (($activity->content['fields']??[]) as $field) {
            $name=(string)$field['name']; $value=$values[$name]??null;
            if (!empty($field['required']) && ($value===null||trim((string)$value)==='')) { throw new \DomainException('Required data field was not filled: '.$name); }
            if (($field['type']??'')==='number' && $value!==null && $value!=='' && !is_numeric($value)) { throw new \DomainException('Data field must be numeric: '.$name); }
            if (($field['type']??'')==='url' && $value!==null && $value!=='' && !preg_match('#^https?://#i',(string)$value)) { throw new \DomainException('Data field must be a URL: '.$name); }
            if (($field['type']??'')==='choice' && $value!==null && $value!=='' && !in_array((string)$value,array_map('strval',$field['options']??[]),true)) { throw new \DomainException('Data field choice is outside options: '.$name); }
            $clean[$name]=$value;
        }
        $approved=empty($activity->content['require_approval']);
        return $this->repository->saveDataEntry(new DataEntry($activity->shopId,$activity->id??0,$activity->courseId,$customerId,$clean,$approved));
    }
    private function assertType(Activity $activity,string $type): void {
        if ($activity->type!==$type) { throw new \DomainException('Activity type mismatch.'); }
        if ($activity->id===null) { throw new \DomainException('Activity id is required.'); }
    }
}
