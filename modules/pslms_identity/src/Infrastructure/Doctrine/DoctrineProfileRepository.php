<?php
declare(strict_types=1);
namespace Pslms\Identity\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Identity\Domain\IdentityProfile;
use Pslms\Identity\Domain\Port\ProfileRepositoryInterface;
final class DoctrineProfileRepository implements ProfileRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function find(int $shopId, int $customerId): ?IdentityProfile {
        $row = $this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_identity_profile WHERE id_shop = ? AND customer_id = ?', [$shopId, $customerId]);
        return $row === false ? null : $this->hydrate($row);
    }
    public function save(IdentityProfile $profile): void {
        $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');
        $this->connection->executeStatement(
            'INSERT INTO '._DB_PREFIX_.'pslms_identity_profile (id_shop,customer_id,display_name,bio,timezone,locale,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),bio=VALUES(bio),timezone=VALUES(timezone),locale=VALUES(locale),updated_at=VALUES(updated_at)',
            [$profile->shopId,$profile->customerId,$profile->displayName,$profile->bio,$profile->timezone,$profile->locale,$now,$now]
        );
    }
    public function listByShop(int $shopId, int $limit = 100): array {
        $rows = $this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_identity_profile WHERE id_shop = ? ORDER BY display_name LIMIT '.max(1,min(500,$limit)), [$shopId]);
        return array_map(fn(array $row): IdentityProfile => $this->hydrate($row), $rows);
    }
    private function hydrate(array $row): IdentityProfile {
        return new IdentityProfile((int)$row['id_shop'],(int)$row['customer_id'],(string)$row['display_name'],(string)($row['bio']??''),(string)$row['timezone'],(string)$row['locale']);
    }
}
