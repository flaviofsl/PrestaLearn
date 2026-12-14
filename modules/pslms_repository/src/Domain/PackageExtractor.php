<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
final class PackageExtractor {
    public function __construct(private readonly int $maxTotalBytes=209715200) {}
    /** Descompacta com protecao contra path traversal e link simbolico. Retorna lista de arquivos relativos. */
    public function extract(string $zipPath,string $destination): array {
        if (!class_exists(\ZipArchive::class)) { throw new \DomainException('ZipArchive extension is required.'); }
        $zip=new \ZipArchive();
        if ($zip->open($zipPath)!==true) { throw new \DomainException('Invalid zip package.'); }
        $total=0; $files=[];
        for ($i=0;$i<$zip->numFiles;$i++) {
            $stat=$zip->statIndex($i);
            if ($stat===false) { continue; }
            $name=str_replace('\\','/',(string)$stat['name']);
            $this->assertSafePath($name);
            $total+=(int)$stat['size'];
            if ($total>$this->maxTotalBytes) { $zip->close(); throw new \DomainException('Package is too large when extracted.'); }
            $external=((int)($stat['external_attr']??0)>>16)&0xFFFF;
            if (($external&0xF000)===0xA000) { $zip->close(); throw new \DomainException('Package contains a symbolic link.'); }
            if (!str_ends_with($name,'/')) { $files[]=$name; }
        }
        if (!is_dir($destination) && !mkdir($destination,0775,true) && !is_dir($destination)) { $zip->close(); throw new \DomainException('Cannot create package directory.'); }
        if (!$zip->extractTo($destination)) { $zip->close(); throw new \DomainException('Cannot extract package.'); }
        $zip->close();
        return $files;
    }
    public function assertSafePath(string $path): void {
        if ($path===''||str_starts_with($path,'/')||preg_match('#^[A-Za-z]:/#',$path)) { throw new \DomainException('Unsafe package path.'); }
        foreach (explode('/',$path) as $part) {
            if ($part==='..') { throw new \DomainException('Unsafe package path traversal.'); }
        }
    }
}
