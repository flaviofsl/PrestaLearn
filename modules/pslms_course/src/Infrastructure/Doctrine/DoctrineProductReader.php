<?php
declare(strict_types=1);
namespace Pslms\Course\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Course\Domain\Port\ProductReaderInterface;
final class DoctrineProductReader implements ProductReaderInterface {
    public function __construct(private readonly Connection $connection) {}
    public function isVirtualProduct(int $shopId,int $productId): ?bool {
        $value=$this->connection->fetchOne('SELECT is_virtual FROM '._DB_PREFIX_.'product WHERE id_product=?',[$productId]);
        return $value===false?null:(bool)$value;
    }
}
