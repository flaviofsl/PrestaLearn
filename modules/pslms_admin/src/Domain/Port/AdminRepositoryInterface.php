<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain\Port;
interface AdminRepositoryInterface {
    /** @return array<string,mixed> */
    public function dashboard(int $shopId): array;
    /** @return array<string,array<int,array<string,mixed>>> */
    public function search(int $shopId,string $term): array;
    /** @return array<int,array<string,mixed>> */
    public function reportRows(int $shopId,string $report,?int $courseId,int $limit=1000): array;
    /** @return array<string,mixed> */
    public function health(int $shopId): array;
    public function expireEnrolments(int $shopId): int;
}
