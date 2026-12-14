<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain\Port;
interface CohortRepositoryInterface {
    public function save(\Pslms\Enrolment\Domain\Cohort $cohort): int;
    /** @return \Pslms\Enrolment\Domain\Cohort[] */ public function listByShop(int $shopId): array;
    public function addMember(int $shopId,int $cohortId,int $customerId): void;
    public function addCourse(int $shopId,int $cohortId,int $courseId,?int $accessDays): void;
    /** @return int[] */ public function memberCustomerIds(int $shopId,int $cohortId): array;
    /** @return array<int,array{courseId:int,accessDays:?int}> */ public function courses(int $shopId,int $cohortId): array;
    public function consumeEnrolmentKey(int $shopId,int $courseId,string $plainKey,\DateTimeImmutable $now): bool;
}
