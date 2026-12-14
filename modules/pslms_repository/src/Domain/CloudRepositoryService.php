<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
/**
 * Repositorio em nuvem por webhook do provedor ou URL assinada configurada.
 * Cobre Drive, Dropbox, OneDrive, Nextcloud, S3 e WebDAV atras de um servico do cliente,
 * sem guardar credencial em tabela.
 */
final class CloudRepositoryService {
    public function listFiles(string $provider,string $folder=''): array {
        return $this->call($provider,'list',['folder'=>$folder]);
    }
    public function importFile(string $provider,string $remoteId): array {
        return $this->call($provider,'import',['remote_id'=>$remoteId]);
    }
    public function signedDownloadUrl(string $provider,string $remoteId,int $ttlSeconds=900): string {
        $result=$this->call($provider,'signed_url',['remote_id'=>$remoteId,'ttl_seconds'=>$ttlSeconds]);
        $url=(string)($result['url']??'');
        if (!str_starts_with($url,'https://')) { throw new \DomainException('Cloud provider returned no signed HTTPS URL.'); }
        return $url;
    }
    private function call(string $provider,string $action,array $payload): array {
        $provider=strtolower(trim($provider));
        if (!in_array($provider,['googledrive','dropbox','onedrive','nextcloud','s3','webdav','youtube'],true)) {
            throw new \InvalidArgumentException('Unsupported cloud repository provider.');
        }
        $url=trim((string)getenv('PSLMS_CLOUD_REPOSITORY_WEBHOOK_URL'));
        if ($url==='') { throw new \DomainException('Cloud repository webhook is not configured.'); }
        $headers=['Content-Type: application/json'];
        $token=trim((string)getenv('PSLMS_CLOUD_REPOSITORY_WEBHOOK_TOKEN'));
        if ($token!=='') { $headers[]='Authorization: Bearer '.$token; }
        $context=stream_context_create(['http'=>[
            'method'=>'POST','header'=>implode("\r\n",$headers),
            'content'=>json_encode(['provider'=>$provider,'action'=>$action]+$payload,JSON_THROW_ON_ERROR),
            'timeout'=>30,'ignore_errors'=>true,
        ]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('Cloud repository request failed.'); }
        $decoded=json_decode($response,true);
        return is_array($decoded)?$decoded:['raw'=>$response];
    }
}
