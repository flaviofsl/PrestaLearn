<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Event;
final class OutboxEvent {
    /** @param array<string,mixed> $payload */
    public function __construct(
        public readonly int $shopId,
        public readonly string $name,
        public readonly array $payload,
        public readonly \DateTimeImmutable $occurredAt,
    ) {}
}
