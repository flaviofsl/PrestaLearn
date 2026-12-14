<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
final class WebhookEndpoint {
    /** @param string[] $events */
    public function __construct(
        public readonly int $shopId, public string $name, public string $url,
        public array $events, public string $secretCiphertext, public bool $active=true,
        public readonly ?int $id=null,
    ) {
        if (trim($name)==='') { throw new \InvalidArgumentException('Webhook name is required.'); }
        if (!preg_match('#^https://#i',$url)) { throw new \InvalidArgumentException('Webhook URL must use HTTPS.'); }
        if ($events===[]) { throw new \InvalidArgumentException('At least one event is required.'); }
    }
    public function subscribesTo(string $event): bool { return $this->active&&in_array($event,$this->events,true); }
}
