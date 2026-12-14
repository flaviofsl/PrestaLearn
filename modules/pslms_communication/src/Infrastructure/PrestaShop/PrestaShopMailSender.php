<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\PrestaShop;
use Pslms\Communication\Domain\Port\EmailSenderInterface;
final class PrestaShopMailSender implements EmailSenderInterface {
    public function send(int $shopId,string $toEmail,string $toName,string $subject,string $body): void {
        if (!class_exists(\Mail::class)) { throw new \DomainException('PrestaShop Mail class is not available.'); }
        $sent=\Mail::Send(
            1,
            'pslms_notification',
            $subject,
            ['{body}'=>nl2br(htmlspecialchars($body,ENT_QUOTES,'UTF-8')),'{subject}'=>$subject],
            $toEmail,
            $toName,
            null,
            null,
            null,
            null,
            dirname(__DIR__,3).'/mails/',
            false,
            $shopId
        );
        if (!$sent) { throw new \DomainException('PrestaShop mail send failed.'); }
    }
}
