<?php
declare(strict_types=1);
namespace Pslms\Course\Domain\Port;
interface EventRecorderInterface {
    public function record(int $shopId,string $name,array $payload): void;
}
