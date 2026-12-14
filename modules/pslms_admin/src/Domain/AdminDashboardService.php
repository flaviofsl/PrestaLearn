<?php
declare(strict_types=1);
namespace Pslms\Admin\Domain;
use Pslms\Admin\Domain\Port\AdminRepositoryInterface;
final class AdminDashboardService {
    public function __construct(private readonly AdminRepositoryInterface $repository) {}
    /** @return array<string,mixed> */
    public function dashboard(int $shopId): array { return $this->repository->dashboard($shopId); }
    /** @return array<string,array<int,array<string,mixed>>> */
    public function search(int $shopId,string $term): array {
        $term=trim($term);
        if (mb_strlen($term)<2) { return []; }
        return $this->repository->search($shopId,$term);
    }
    /** @return array<string,mixed> */
    public function health(int $shopId): array { return $this->repository->health($shopId); }
}
