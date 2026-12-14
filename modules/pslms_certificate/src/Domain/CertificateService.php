<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
use Pslms\Certificate\Domain\Port\AuditLoggerInterface;
use Pslms\Certificate\Domain\Port\CertificateRepositoryInterface;
use Pslms\Certificate\Domain\Port\EventRecorderInterface;
final class CertificateService {
    public function __construct(
        private readonly CertificateRepositoryInterface $repository,
        private readonly CompletionEvaluator $evaluator,
        private readonly AuditLoggerInterface $audit,
        private readonly EventRecorderInterface $events,
    ) {}
    /** @return array{evaluation:CompletionEvaluation,completion_id:?int,certificate:?Certificate} */
    public function recalculate(int $shopId,int $courseId,int $customerId,string $origin='recalculate',bool $manualApproved=false): array {
        $rule=$this->repository->findRule($shopId,$courseId);
        $snapshot=$this->repository->snapshot($shopId,$courseId,$customerId,$manualApproved);
        $evaluation=$this->evaluator->evaluate($rule,$snapshot);
        if (!$evaluation->completed) {
            return ['evaluation'=>$evaluation,'completion_id'=>$this->repository->findCompletionId($shopId,$courseId,$customerId),'certificate'=>null];
        }
        $existing=$this->repository->findCompletionId($shopId,$courseId,$customerId);
        $completionId=$this->repository->saveCompletion($shopId,$courseId,$customerId,$snapshot->enrolmentId,$evaluation->activityPercent,$evaluation->gradePercent,[
            'activity_percent'=>$rule->activityPercent,'min_grade_percent'=>$rule->minGradePercent,'min_days'=>$rule->minDays,
            'required_activity_ids'=>$rule->requiredActivityIds,'required_quiz_ids'=>$rule->requiredQuizIds,'required_media_ids'=>$rule->requiredMediaIds,
        ],$origin);
        if ($existing===null) {
            $this->audit->log($shopId,'system',null,'course.completed','course_completion',$completionId,['course_id'=>$courseId,'customer_id'=>$customerId]);
            $this->events->record($shopId,'CourseCompleted',['course_id'=>$courseId,'customer_id'=>$customerId,'completion_id'=>$completionId]);
        }
        $certificate=null;
        if ($rule->autoIssue) {
            $certificate=$this->issue($shopId,$courseId,$customerId,$completionId,$evaluation->gradePercent);
        }
        return ['evaluation'=>$evaluation,'completion_id'=>$completionId,'certificate'=>$certificate];
    }
    public function issue(int $shopId,int $courseId,int $customerId,int $completionId,?float $gradePercent=null): Certificate {
        $existing=$this->repository->findIssuedForCompletion($shopId,$completionId);
        if ($existing!==null) { return $existing; }
        $course=$this->repository->courseInfo($shopId,$courseId);
        if ($course===null) { throw new \DomainException('Course not found.'); }
        $template=$this->repository->findTemplate($shopId,$courseId);
        $now=(new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $certificate=new Certificate(
            $shopId,$courseId,$customerId,$completionId,$this->publicCode(),
            $this->repository->studentName($customerId),$course['title'],$course['workload_minutes'],
            $now,$now,$gradePercent,$template['id']??null,$template['version']??1
        );
        $id=$this->repository->issue($certificate);
        $issued=new Certificate($shopId,$courseId,$customerId,$completionId,$certificate->publicCode,$certificate->studentName,$certificate->courseTitle,$certificate->workloadMinutes,$certificate->completedAt,$certificate->issuedAt,$gradePercent,$certificate->templateId,$certificate->templateVersion,'issued','',null,$id);
        $this->audit->log($shopId,'system',null,'certificate.issued','certificate',$id,['course_id'=>$courseId,'customer_id'=>$customerId,'code'=>$certificate->publicCode]);
        $this->events->record($shopId,'CertificateIssued',['course_id'=>$courseId,'customer_id'=>$customerId,'certificate_id'=>$id,'code'=>$certificate->publicCode]);
        return $issued;
    }
    public function revoke(int $shopId,int $certificateId,string $reason,?int $actorId=null): void {
        if (trim($reason)==='') { throw new \DomainException('Revoke reason is required.'); }
        $this->repository->revoke($shopId,$certificateId,trim($reason));
        $this->audit->log($shopId,'employee',$actorId,'certificate.revoked','certificate',$certificateId,['reason'=>trim($reason)]);
    }
    public function reissue(int $shopId,int $certificateId,?int $actorId=null): Certificate {
        $old=$this->repository->findCertificate($shopId,$certificateId);
        if ($old===null) { throw new \DomainException('Certificate not found.'); }
        $new=$this->issue($shopId,$old->courseId,$old->customerId,$old->completionId,$old->gradePercent);
        if ($new->id!==null&&$new->id!==$old->id) {
            $this->repository->markReplaced($shopId,$certificateId,$new->id);
        }
        $this->audit->log($shopId,'employee',$actorId,'certificate.reissued','certificate',$new->id,['replaces'=>$certificateId]);
        return $new;
    }
    private function publicCode(): string {
        $raw=strtoupper(bin2hex(random_bytes(8)));
        return 'PSLMS-'.substr($raw,0,4).'-'.substr($raw,4,4).'-'.substr($raw,8,4).'-'.substr($raw,12,4);
    }
}
