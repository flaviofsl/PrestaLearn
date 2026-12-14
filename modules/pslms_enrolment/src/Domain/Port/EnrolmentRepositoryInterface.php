<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain\Port;
interface EnrolmentRepositoryInterface {
    public function findByIdempotencyKey(int $shopId,int $courseId,int $customerId,string $method,string $sourceType,string $sourceId): ?\Pslms\Enrolment\Domain\Enrolment;
    public function save(\Pslms\Enrolment\Domain\Enrolment $enrolment): int;
    public function updateStatus(int $shopId,int $id,string $status): void;
    /** @return \Pslms\Enrolment\Domain\Enrolment[] */ public function listForCustomer(int $shopId,int $customerId): array;
    /** @return \Pslms\Enrolment\Domain\Enrolment[] */ public function listByShop(int $shopId,int $limit=200): array;
    /** @return \Pslms\Enrolment\Domain\Enrolment[] */ public function listExpiredActive(\DateTimeImmutable $now,int $limit=500): array;
    public function findActive(int $shopId,int $courseId,int $customerId): ?\Pslms\Enrolment\Domain\Enrolment;
}
