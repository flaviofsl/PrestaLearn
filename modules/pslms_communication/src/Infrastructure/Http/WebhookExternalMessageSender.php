<?php
declare(strict_types=1);
namespace Pslms\Communication\Infrastructure\Http;
use Pslms\Communication\Domain\Port\ExternalMessageSenderInterface;
/**
 * SMS, Matrix e customlink por webhook do provedor.
 * Ambiente: PSLMS_SMS_WEBHOOK_URL, PSLMS_MATRIX_WEBHOOK_URL, PSLMS_CUSTOMLINK_WEBHOOK_URL e token opcional por canal.
 */
final class WebhookExternalMessageSender implements ExternalMessageSenderInterface {
    public function isConfigured(string $channel): bool { return $this->url($channel)!==''; }
    public function send(string $channel,int $shopId,string $destination,string $subject,string $body): void {
        $url=$this->url($channel);
        if ($url==='') { throw new \DomainException('External message channel is not configured: '.$channel); }
        $payload=json_encode(['channel'=>$channel,'shop_id'=>$shopId,'destination'=>$destination,'subject'=>$subject,'body'=>$body],JSON_THROW_ON_ERROR);
        $headers=['Content-Type: application/json'];
        $token=trim((string)getenv('PSLMS_'.strtoupper($channel).'_WEBHOOK_TOKEN'));
        if ($token!=='') { $headers[]='Authorization: Bearer '.$token; }
        $context=stream_context_create(['http'=>['method'=>'POST','header'=>implode("\r\n",$headers),'content'=>$payload,'timeout'=>10,'ignore_errors'=>true]]);
        if (@file_get_contents($url,false,$context)===false) { throw new \DomainException('External message webhook failed: '.$channel); }
    }
    private function url(string $channel): string {
        return trim((string)getenv('PSLMS_'.strtoupper($channel).'_WEBHOOK_URL'));
    }
}
