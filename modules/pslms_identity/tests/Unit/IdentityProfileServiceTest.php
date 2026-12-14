<?php
declare(strict_types=1);
namespace Pslms\Identity\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Identity\Domain\IdentityProfile;
use Pslms\Identity\Domain\IdentityProfileService;
use Pslms\Identity\Domain\Port\ProfileRepositoryInterface;
final class IdentityProfileServiceTest extends TestCase {
    public function testEnsureProfileCreatesOnce(): void {
        $repo = new class implements ProfileRepositoryInterface {
            public ?IdentityProfile $saved = null;
            public function find(int $shopId, int $customerId): ?IdentityProfile { return $this->saved; }
            public function save(IdentityProfile $profile): void { $this->saved = $profile; }
            public function listByShop(int $shopId, int $limit = 100): array { return $this->saved ? [$this->saved] : []; }
        };
        $service = new IdentityProfileService($repo);
        $first = $service->ensureProfile(1, 10, 'Flavio');
        $second = $service->ensureProfile(1, 10, 'Outro nome');
        self::assertSame('Flavio', $first->displayName);
        self::assertSame('Flavio', $second->displayName);
    }
}
