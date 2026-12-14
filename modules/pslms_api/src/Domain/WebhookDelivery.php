<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
final class WebhookDelivery {
    public function __construct(
        public readonly int $shopId, public readonly int $endpointId, public readonly ?int $outboxEventId,
        public string $eventName, public array $payload, public string $status='pending',
        public int $attempts=0, public readonly ?int $id=null,
    ) {}
}
