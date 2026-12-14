<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain\Port;
use Pslms\Grade\Domain\Rubric;
interface RubricRepositoryInterface {
    public function save(Rubric $rubric): int;
    public function find(int $shopId,int $rubricId): ?Rubric;
    /** @return Rubric[] */
    public function rubrics(int $shopId,int $courseId): array;
    public function saveGrading(int $shopId,int $rubricId,int $courseId,int $customerId,?int $itemId,?int $activityId,array $selections,array $result,string $feedback,?int $actorId): int;
    /** @return array<int,array<string,mixed>> */
    public function gradings(int $shopId,int $courseId): array;
}
