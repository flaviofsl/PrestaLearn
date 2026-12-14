<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain\Port;
interface EventRecorderInterface {
    public function record(int $shopId,string $eventName,array $payload): void;
}
