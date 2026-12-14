<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain\Port;
use Pslms\Certificate\Domain\Certificate;
use Pslms\Certificate\Domain\CompletionRule;
use Pslms\Certificate\Domain\CompletionSnapshot;
interface CertificateRepositoryInterface {
    public function saveRule(CompletionRule $rule): int;
    public function findRule(int $shopId,int $courseId): CompletionRule;
    public function snapshot(int $shopId,int $courseId,int $customerId,bool $manualApproved=false): CompletionSnapshot;
    /** Retorna id da conclusao, preservando a primeira data. */
    public function saveCompletion(int $shopId,int $courseId,int $customerId,?int $enrolmentId,float $activityPercent,?float $gradePercent,array $rule,string $origin): int;
    public function findCompletionId(int $shopId,int $courseId,int $customerId): ?int;
    /** @return array<int,array<string,mixed>> */
    public function completions(int $shopId,?int $courseId=null): array;
    /** @return int[] customer ids with active enrolment */
    public function activeStudentIds(int $shopId,int $courseId): array;
    public function saveTemplate(int $shopId,?int $courseId,string $name,string $html): int;
    /** @return array{id:int,html:string,version:int}|null */
    public function findTemplate(int $shopId,int $courseId): ?array;
    public function issue(Certificate $certificate): int;
    public function findCertificate(int $shopId,int $certificateId): ?Certificate;
    public function findByCode(string $code): ?Certificate;
    public function findIssuedForCompletion(int $shopId,int $completionId): ?Certificate;
    /** @return Certificate[] */
    public function certificatesForStudent(int $shopId,int $customerId): array;
    /** @return Certificate[] */
    public function certificates(int $shopId,?int $courseId=null): array;
    public function revoke(int $shopId,int $certificateId,string $reason): void;
    public function markReplaced(int $shopId,int $certificateId,int $newCertificateId): void;
    /** @return array{title:string,workload_minutes:?int,slug:string}|null */
    public function courseInfo(int $shopId,int $courseId): ?array;
    public function courseIdBySlug(int $shopId,string $slug): ?int;
    public function studentName(int $customerId): string;
    public function canReview(int $shopId,int $courseId,int $customerId): bool;
}
