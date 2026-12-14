<?php
declare(strict_types=1);
namespace Pslms\Communication\Domain\Port;
interface EmailSenderInterface {
    public function send(int $shopId,string $toEmail,string $toName,string $subject,string $body): void;
}
