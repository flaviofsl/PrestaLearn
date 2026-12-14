<?php
declare(strict_types=1);
namespace Pslms\Identity\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Identity\Domain\ExternalIdentity;
use Pslms\Identity\Domain\Port\ExternalIdentityRepositoryInterface;
final class DoctrineExternalIdentityRepository implements ExternalIdentityRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function findByProvider(int $shopId, string $provider, string $externalId): ?ExternalIdentity {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_identity_external WHERE id_shop=? AND provider=? AND external_id=?',[$shopId,$provider,$externalId]);
        return $row===false?null:new ExternalIdentity((int)$row['id_shop'],(int)$row['customer_id'],(string)$row['provider'],(string)$row['external_id'],(string)$row['email_at_link']);
    }
    public function save(ExternalIdentity $i): void {
        $this->connection->insert(_DB_PREFIX_.'pslms_identity_external',[
            'id_shop'=>$i->shopId,'customer_id'=>$i->customerId,'provider'=>$i->provider,'external_id'=>$i->externalId,
            'email_at_link'=>$i->emailAtLink,'linked_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
    }
}
