<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain;
final class OrderSummary {
    /** @param array<int,array{orderDetailId:int,productId:int,productAttributeId:int}> $items */
    public function __construct(
        public readonly int $orderId,
        public readonly int $shopId,
        public readonly int $customerId,
        public readonly bool $paid,
        public readonly array $items,
    ) {}
}
