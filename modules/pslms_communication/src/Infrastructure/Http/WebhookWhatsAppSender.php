<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Http;
use Pslms\Communication\Domain\Port\WhatsAppSenderInterface;
/**
 * Ponte para o inbox WhatsApp da TeuSoftware por webhook configurado na loja.
 * Configuracao por variavel de ambiente para nao guardar segredo em tabela nesta versao:
 * PSLMS_WHATSAPP_WEBHOOK_URL e PSLMS_WHATSAPP_WEBHOOK_TOKEN.
 */
final class WebhookWhatsAppSender implements WhatsAppSenderInterface {
    public function isConfigured(int $shopId): bool {
        return trim((string)getenv('PSLMS_WHATSAPP_WEBHOOK_URL'))!=='';
    }
    public function send(int $shopId,string $phone,string $body): void {
        $url=trim((string)getenv('PSLMS_WHATSAPP_WEBHOOK_URL'));
        if ($url==='') { throw new \DomainException('WhatsApp bridge is not configured.'); }
        $payload=json_encode(['shop_id'=>$shopId,'phone'=>$phone,'body'=>$body],JSON_THROW_ON_ERROR);
        $headers=['Content-Type: application/json'];
        $token=trim((string)getenv('PSLMS_WHATSAPP_WEBHOOK_TOKEN'));
        if ($token!=='') { $headers[]='Authorization: Bearer '.$token; }
        $context=stream_context_create(['http'=>['method'=>'POST','header'=>implode("\r\n",$headers),'content'=>$payload,'timeout'=>10,'ignore_errors'=>true]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('WhatsApp webhook request failed.'); }
    }
}
