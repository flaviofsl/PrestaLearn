<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Enrolment\Domain\OrderSummary;
use Pslms\Enrolment\Domain\Port\OrderReaderInterface;
final class DoctrineOrderReader implements OrderReaderInterface {
    public function __construct(private readonly Connection $connection) {}
    public function order(int $orderId): ?OrderSummary {
        $row=$this->connection->fetchAssociative(
            'SELECT o.id_order,o.id_shop,o.id_customer,os.paid FROM '._DB_PREFIX_.'orders o LEFT JOIN '._DB_PREFIX_.'order_state os ON os.id_order_state=o.current_state WHERE o.id_order=?',
            [$orderId]
        );
        if ($row===false) { return null; }
        $items=$this->connection->fetchAllAssociative('SELECT id_order_detail,product_id,product_attribute_id FROM '._DB_PREFIX_.'order_detail WHERE id_order=?',[$orderId]);
        return new OrderSummary(
            (int)$row['id_order'],(int)$row['id_shop'],(int)$row['id_customer'],(bool)($row['paid']??false),
            array_map(fn(array $i):array=>['orderDetailId'=>(int)$i['id_order_detail'],'productId'=>(int)$i['product_id'],'productAttributeId'=>(int)$i['product_attribute_id']],$items)
        );
    }
}
