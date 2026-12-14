<?php
declare(strict_types=1);
namespace Pslms\Api\Domain\Port;
use Pslms\Api\Domain\WebhookDelivery;
use Pslms\Api\Domain\WebhookEndpoint;
interface WebhookRepositoryInterface {
    public function saveEndpoint(WebhookEndpoint $endpoint): int;
    /** @return WebhookEndpoint[] */
    public function endpoints(int $shopId,bool $onlyActive=false): array;
    public function findEndpoint(int $shopId,int $endpointId): ?WebhookEndpoint;
    public function deactivateEndpoint(int $shopId,int $endpointId): void;
    /** Cria entregas a partir do outbox sem marcar o outbox como processado. */
    public function enqueueFromOutbox(int $shopId,int $limit=100): int;
    public function enqueueManual(WebhookEndpoint $endpoint,string $eventName,array $payload): int;
    /** @return WebhookDelivery[] */
    public function dueDeliveries(int $shopId,int $limit=100): array;
    public function markDelivered(int $shopId,int $deliveryId,int $httpStatus): void;
    public function markRetry(int $shopId,int $deliveryId,?int $httpStatus,string $error,int $delayMinutes): void;
    public function markFailed(int $shopId,int $deliveryId,?int $httpStatus,string $error): void;
    /** @return array<int,array<string,mixed>> */
    public function recentDeliveries(int $shopId,int $limit=100): array;
}
