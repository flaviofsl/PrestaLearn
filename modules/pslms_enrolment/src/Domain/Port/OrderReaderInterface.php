<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain\Port;
interface OrderReaderInterface {
    public function order(int $orderId): ?\Pslms\Enrolment\Domain\OrderSummary;
}
