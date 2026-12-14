<?php
declare(strict_types=1);
namespace Pslms\Identity\Domain;
use Pslms\Identity\Domain\Port\ExternalIdentityRepositoryInterface;
final class ExternalIdentityLinker {
    public function __construct(private readonly ExternalIdentityRepositoryInterface $repository) {}
    public function link(int $loggedCustomerId, ExternalIdentity $identity): void {
        if ($loggedCustomerId <= 0 || $loggedCustomerId !== $identity->customerId) {
            throw new \DomainException('External identity can only be linked by the logged customer.');
        }
        $existing = $this->repository->findByProvider($identity->shopId, $identity->provider, $identity->externalId);
        if ($existing !== null && $existing->customerId !== $identity->customerId) {
            throw new \DomainException('External identity already linked to another customer.');
        }
        if ($existing === null) { $this->repository->save($identity); }
    }
}
