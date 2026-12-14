<?php
declare(strict_types=1);
namespace Pslms\Api\Domain;
/** Segredo de webhook cifrado com AES-256-GCM e chave de ambiente. */
final class WebhookSecretCipher {
    public function __construct(private readonly ?string $key=null) {}
    public function isConfigured(): bool { return $this->rawKey()!==null; }
    public function encrypt(string $secret): string {
        $key=$this->rawKey();
        if ($key===null) { throw new ApiException('webhook_key_missing','PSLMS_WEBHOOK_ENCRYPTION_KEY is not configured.',500); }
        $iv=random_bytes(12); $tag='';
        $cipher=openssl_encrypt($secret,'aes-256-gcm',$key,OPENSSL_RAW_DATA,$iv,$tag);
        if ($cipher===false) { throw new ApiException('webhook_encrypt_failed','Could not encrypt webhook secret.',500); }
        return base64_encode($iv.$tag.$cipher);
    }
    public function decrypt(string $ciphertext): string {
        $key=$this->rawKey();
        if ($key===null) { throw new ApiException('webhook_key_missing','PSLMS_WEBHOOK_ENCRYPTION_KEY is not configured.',500); }
        $raw=base64_decode($ciphertext,true);
        if ($raw===false||strlen($raw)<29) { throw new ApiException('webhook_secret_invalid','Stored webhook secret is invalid.',500); }
        $plain=openssl_decrypt(substr($raw,28),'aes-256-gcm',$key,OPENSSL_RAW_DATA,substr($raw,0,12),substr($raw,12,16));
        if ($plain===false) { throw new ApiException('webhook_secret_invalid','Stored webhook secret could not be decrypted.',500); }
        return $plain;
    }
    private function rawKey(): ?string {
        $value=$this->key ?? (string)getenv('PSLMS_WEBHOOK_ENCRYPTION_KEY');
        $value=trim($value);
        if ($value==='') { return null; }
        $decoded=base64_decode($value,true);
        if ($decoded!==false&&strlen($decoded)===32) { return $decoded; }
        return hash('sha256',$value,true);
    }
}
