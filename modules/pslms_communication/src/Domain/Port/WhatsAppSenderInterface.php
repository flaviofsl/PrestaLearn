<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain\Port;
interface WhatsAppSenderInterface {
    public function isConfigured(int $shopId): bool;
    public function send(int $shopId,string $phone,string $body): void;
}
