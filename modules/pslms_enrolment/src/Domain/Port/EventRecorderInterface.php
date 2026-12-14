<?php
declare(strict_types=1);
namespace Pslms\Enrolment\Domain\Port;
interface EventRecorderInterface {
    public function record(int $shopId,string $name,array $payload): void;
}
