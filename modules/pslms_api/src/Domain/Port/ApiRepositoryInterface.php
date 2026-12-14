<?php
declare(strict_types=1);
namespace Pslms\Api\Domain\Port;
use Pslms\Api\Domain\ApiToken;
interface ApiRepositoryInterface {
    public function saveToken(ApiToken $token): int;
    public function findTokenByHash(string $hash): ?ApiToken;
    /** @return ApiToken[] */
    public function tokens(int $shopId): array;
    public function revokeToken(int $shopId,int $tokenId): void;
    public function touchToken(int $tokenId): void;
    public function recentRequestCount(int $tokenId,int $seconds=60): int;
    public function logRequest(int $shopId,?int $tokenId,string $method,string $route,int $status,int $durationMs): void;
    /** @return array<int,array<string,mixed>> */
    public function courses(int $shopId,int $page,int $perPage): array;
    public function coursesTotal(int $shopId): int;
    /** @return array<string,mixed>|null */
    public function course(int $shopId,int $courseId): ?array;
    /** @return array<int,array<string,mixed>> */
    public function courseActivities(int $shopId,int $courseId): array;
    /** @return array<string,mixed>|null */
    public function student(int $shopId,int $customerId): ?array;
    /** @return array<int,array<string,mixed>> */
    public function enrolments(int $shopId,?int $courseId,?int $customerId,int $page,int $perPage): array;
    /** @return array<int,array<string,mixed>> */
    public function studentProgress(int $shopId,int $customerId): array;
    /** @return array<int,array<string,mixed>> */
    public function studentGrades(int $shopId,int $customerId): array;
    /** @return array<int,array<string,mixed>> */
    public function courseMediaProgress(int $shopId,int $courseId): array;
    /** @return array<string,mixed> */
    public function summary(int $shopId): array;
    /** @return array{body_hash:string,status:int,response:array}|null */
    public function findIdempotency(int $tokenId,string $key): ?array;
    public function saveIdempotency(int $shopId,int $tokenId,string $key,string $bodyHash,int $status,array $response): void;
    public function createEnrolment(int $shopId,int $courseId,int $customerId,?string $startsAt,?string $endsAt,string $sourceId): array;
    public function updateEnrolmentStatus(int $shopId,int $enrolmentId,string $status): ?array;
    public function queueNotification(int $shopId,int $customerId,string $body,array $channels,string $dedupeBase): array;
    public function grantRole(int $shopId,int $customerId,string $role,int $courseId): array;
    /** @return array<int,array<string,mixed>> */
    public function studentCertificates(int $shopId,int $customerId): array;
}
