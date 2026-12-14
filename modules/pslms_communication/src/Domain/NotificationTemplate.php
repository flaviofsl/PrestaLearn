<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain;
final class NotificationTemplate {
    public function __construct(
        public readonly int $shopId, public string $eventName, public string $channel,
        public string $subject, public string $body, public bool $essential=false, public readonly ?int $id=null,
    ) {
        if (!in_array($channel,['email','whatsapp','internal','sms','matrix','customlink','push','popup'],true)) { throw new \InvalidArgumentException('Invalid notification channel.'); }
        if (trim($eventName)===''||trim($body)==='') { throw new \InvalidArgumentException('Template event and body are required.'); }
    }
}
