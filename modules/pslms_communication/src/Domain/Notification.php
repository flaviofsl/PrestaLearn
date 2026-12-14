<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain;
final class Notification {
    /** @param array<string,mixed> $payload */
    public function __construct(
        public readonly int $shopId, public readonly int $customerId, public string $eventName,
        public string $channel, public string $subject, public string $body, public string $dedupeKey,
        public string $status='pending', public int $attempts=0, public ?\DateTimeImmutable $scheduledAt=null,
        public array $payload=[], public readonly ?int $id=null,
    ) {
        if (!in_array($channel,['email','whatsapp','internal','sms','matrix','customlink','push','popup'],true)) { throw new \InvalidArgumentException('Invalid notification channel.'); }
        if (!in_array($status,['pending','sent','failed','skipped'],true)) { throw new \InvalidArgumentException('Invalid notification status.'); }
    }
}
