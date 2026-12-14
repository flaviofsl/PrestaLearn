<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
final class WebhookSigner {
    public function signature(string $secret,int $timestamp,string $body): string {
        return 'sha256='.hash_hmac('sha256',$timestamp.'.'.$body,$secret);
    }
    public function verify(string $secret,int $timestamp,string $body,string $signature,int $toleranceSeconds=300,?int $now=null): bool {
        $now ??= time();
        if (abs($now-$timestamp)>$toleranceSeconds) { return false; }
        return hash_equals($this->signature($secret,$timestamp,$body),$signature);
    }
}
