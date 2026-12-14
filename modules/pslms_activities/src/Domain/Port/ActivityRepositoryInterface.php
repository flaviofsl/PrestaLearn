<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain\Port;
interface ActivityRepositoryInterface {
    public function save(\Pslms\Activities\Domain\Activity $activity): int;
    public function find(int $shopId,int $activityId): ?\Pslms\Activities\Domain\Activity;
    /** @return \Pslms\Activities\Domain\Activity[] */ public function listForCourse(int $shopId,int $courseId,bool $onlyVisible): array;
    /** @return \Pslms\Activities\Domain\Activity[] */ public function listByShop(int $shopId,int $limit=200): array;
    public function archive(int $shopId,int $activityId): void;
    public function findCompletion(int $shopId,int $activityId,int $customerId): ?\Pslms\Activities\Domain\Completion;
    public function saveCompletion(\Pslms\Activities\Domain\Completion $completion): void;
    /** @return array<int,\Pslms\Activities\Domain\Completion> indexed by activity id */
    public function completionsForCustomer(int $shopId,int $courseId,int $customerId): array;
    public function courseIdBySlug(int $shopId,string $slug): ?int;
    /** @return array<int,array{id:int,title:string,position:int}> indexed by section id */
    public function sectionsForCourse(int $shopId,int $courseId): array;
}
