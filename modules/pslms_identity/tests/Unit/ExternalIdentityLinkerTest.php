<?php
declare(strict_types=1);
namespace Pslms\Identity\Tests\Unit;
use PHPUnit\Framework\TestCase;
use Pslms\Identity\Domain\ExternalIdentity;
use Pslms\Identity\Domain\ExternalIdentityLinker;
use Pslms\Identity\Domain\Port\ExternalIdentityRepositoryInterface;
final class ExternalIdentityLinkerTest extends TestCase {
    public function testCannotLinkForAnotherCustomer(): void {
        $repo = new class implements ExternalIdentityRepositoryInterface {
            public function findByProvider(int $shopId, string $provider, string $externalId): ?ExternalIdentity { return null; }
            public function save(ExternalIdentity $identity): void {}
        };
        $this->expectException(\DomainException::class);
        (new ExternalIdentityLinker($repo))->link(99, new ExternalIdentity(1, 10, 'oauth2', 'abc'));
    }
}
