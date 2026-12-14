<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
/**
 * Conversao de arquivo, portfolio e plagio por provedor externo configurado por ambiente.
 * PSLMS_FILE_CONVERTER_WEBHOOK_URL, PSLMS_PLAGIARISM_WEBHOOK_URL e tokens opcionais.
 */
final class ExternalServices {
    public function convertFile(string $sourceUrl,string $targetFormat): array {
        return $this->post('PSLMS_FILE_CONVERTER_WEBHOOK_URL',['source_url'=>$sourceUrl,'target_format'=>$targetFormat]);
    }
    public function checkPlagiarism(string $text,?int $fileId=null): array {
        return $this->post('PSLMS_PLAGIARISM_WEBHOOK_URL',['text'=>$text,'file_id'=>$fileId]);
    }
    /** Portfolio do aluno em manifesto JSON portavel, sem vazar caminho fisico. */
    public function portfolioManifest(int $customerId,array $files,array $certificates,array $grades): array {
        return [
            'customer_id'=>$customerId,
            'exported_at'=>gmdate('c'),
            'files'=>array_map(fn(array $f):array=>[
                'name'=>$f['original_name']??$f['name']??'file',
                'course_id'=>$f['course_id']??null,
                'mime_type'=>$f['mime_type']??null,
                'size_bytes'=>$f['size_bytes']??null,
            ],$files),
            'certificates'=>$certificates,
            'grades'=>$grades,
        ];
    }
    private function post(string $envName,array $payload): array {
        $url=trim((string)getenv($envName));
        if ($url==='') { throw new \DomainException($envName.' is not configured.'); }
        $headers=['Content-Type: application/json'];
        $token=trim((string)getenv(str_replace('_URL','_TOKEN',$envName)));
        if ($token!=='') { $headers[]='Authorization: Bearer '.$token; }
        $context=stream_context_create(['http'=>['method'=>'POST','header'=>implode("\r\n",$headers),'content'=>json_encode($payload,JSON_THROW_ON_ERROR),'timeout'=>20,'ignore_errors'=>true]]);
        $response=@file_get_contents($url,false,$context);
        if ($response===false) { throw new \DomainException('External service request failed.'); }
        $decoded=json_decode($response,true);
        return is_array($decoded)?$decoded:['raw'=>$response];
    }
}
