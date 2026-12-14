<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
/** Scanner ClamAV por socket TCP INSTREAM, configurado por ambiente. */
final class ClamAvScanner {
    public function isConfigured(): bool {
        return trim((string)getenv('PSLMS_CLAMAV_HOST'))!=='';
    }
    /** @return array{status:string,detail:string} clean, infected ou pending */
    public function scanFile(string $path): array {
        if (!$this->isConfigured()) { return ['status'=>'pending','detail'=>'ClamAV is not configured.']; }
        if (!is_file($path)) { return ['status'=>'pending','detail'=>'File not found for scan.']; }
        $host=trim((string)getenv('PSLMS_CLAMAV_HOST'));
        $port=(int)(getenv('PSLMS_CLAMAV_PORT') ?: 3310);
        $socket=@stream_socket_client("tcp://{$host}:{$port}",$errno,$errstr,5);
        if ($socket===false) { return ['status'=>'pending','detail'=>'ClamAV connection failed.']; }
        fwrite($socket,"zINSTREAM\0");
        $handle=fopen($path,'rb');
        while (!feof($handle)) {
            $chunk=fread($handle,8192);
            if ($chunk===false||$chunk==='') { break; }
            fwrite($socket,pack('N',strlen($chunk)).$chunk);
        }
        fclose($handle);
        fwrite($socket,pack('N',0));
        $response=trim((string)stream_get_contents($socket));
        fclose($socket);
        if (str_contains($response,'FOUND')) { return ['status'=>'infected','detail'=>$response]; }
        if (str_contains($response,'OK')) { return ['status'=>'clean','detail'=>$response]; }
        return ['status'=>'pending','detail'=>$response];
    }
}
