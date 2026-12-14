<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain\Port;
use Pslms\Grade\Domain\Grade;
use Pslms\Grade\Domain\GradeCategory;
use Pslms\Grade\Domain\GradeItem;
interface GradeRepositoryInterface {
    public function saveCategory(GradeCategory $category): int;
    /** @return GradeCategory[] */
    public function categories(int $shopId,int $courseId): array;
    public function saveItem(GradeItem $item): int;
    public function findItem(int $shopId,int $itemId): ?GradeItem;
    public function findItemByActivity(int $shopId,int $activityId,?string $sourceType=null): ?GradeItem;
    /** @return GradeItem[] */
    public function items(int $shopId,int $courseId,bool $onlyVisible=false): array;
    public function saveGrade(Grade $grade,bool $respectOverride=true): void;
    /** @return array<int,Grade> indexed by item id */
    public function gradesForCustomer(int $shopId,int $courseId,int $customerId): array;
    /** @return Grade[] */
    public function gradesForCourse(int $shopId,int $courseId): array;
    /** @return array<int,array{letter:string,min_percent:float}> */
    public function letters(int $shopId,int $courseId): array;
    public function courseIdBySlug(int $shopId,string $slug): ?int;
}
