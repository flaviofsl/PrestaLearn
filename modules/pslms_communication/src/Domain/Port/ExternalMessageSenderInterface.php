<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain\Port;
interface ExternalMessageSenderInterface {
    public function isConfigured(string $channel): bool;
    public function send(string $channel,int $shopId,string $destination,string $subject,string $body): void;
}
