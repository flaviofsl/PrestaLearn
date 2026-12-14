<?php
declare(strict_types=1);
namespace Pslms\Api\Infrastructure\Http;
use Pslms\Api\Domain\Port\WebhookHttpClientInterface;
final class StreamWebhookHttpClient implements WebhookHttpClientInterface {
    public function post(string $url,string $body,array $headers): int {
        $lines=[];
        foreach ($headers as $name=>$value) { $lines[]=$name.': '.$value; }
        $context=stream_context_create(['http'=>[
            'method'=>'POST','header'=>implode("\r\n",$lines),'content'=>$body,
            'timeout'=>10,'ignore_errors'=>true,'follow_location'=>0,
        ]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false&&empty($http_response_header)) {
            throw new \DomainException('Webhook HTTP request failed.');
        }
        $statusLine=$http_response_header[0]??'';
        if (!preg_match('#\s(\d{3})\s#',$statusLine,$m)) { throw new \DomainException('Webhook HTTP response has no status.'); }
        return (int)$m[1];
    }
}
