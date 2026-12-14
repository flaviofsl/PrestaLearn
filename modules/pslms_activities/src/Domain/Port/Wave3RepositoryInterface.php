<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain\Port;
use Pslms\Activities\Domain\AssignSubmission;
use Pslms\Activities\Domain\DataEntry;
use Pslms\Activities\Domain\WikiPage;
use Pslms\Activities\Domain\WorkshopAssessment;
use Pslms\Activities\Domain\WorkshopSubmission;
interface Wave3RepositoryInterface {
    public function saveAssignSubmission(AssignSubmission $submission,bool $allowResubmit): int;
    public function findAssignSubmission(int $shopId,int $activityId,int $customerId): ?AssignSubmission;
    /** @return AssignSubmission[] */
    public function assignSubmissions(int $shopId,int $activityId): array;
    public function gradeAssignSubmission(int $shopId,int $submissionId,float $grade,string $feedback,?int $gradedBy): void;
    public function saveWorkshopSubmission(WorkshopSubmission $submission): int;
    /** @return WorkshopSubmission[] */
    public function workshopSubmissions(int $shopId,int $activityId): array;
    public function findWorkshopSubmission(int $shopId,int $submissionId): ?WorkshopSubmission;
    public function saveWorkshopAssessment(WorkshopAssessment $assessment): int;
    /** @return WorkshopAssessment[] */
    public function workshopAssessments(int $shopId,int $activityId): array;
    public function saveWikiPage(WikiPage $page,int $customerId): int;
    /** @return WikiPage[] */
    public function wikiPages(int $shopId,int $activityId): array;
    /** @return array<int,array{version:int,customer_id:int,content:string,created_at:string}> */
    public function wikiRevisions(int $shopId,int $pageId): array;
    public function saveDataEntry(DataEntry $entry): int;
    /** @return DataEntry[] */
    public function dataEntries(int $shopId,int $activityId,bool $onlyApproved=true): array;
}
