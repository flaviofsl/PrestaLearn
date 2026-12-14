<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
final class UploadValidator {
    /** @var string[] */
    private array $blocked=['php','phtml','phar','exe','sh','bat','cmd','com','msi','dll','so'];
    /** @var array<string,string[]> extensao => mimes aceitos, vazio aceita qualquer mime nao executavel */
    private array $allowed=[
        'pdf'=>['application/pdf'],'txt'=>['text/plain'],'md'=>['text/plain','text/markdown'],
        'doc'=>[],'docx'=>[],'xls'=>[],'xlsx'=>[],'ppt'=>[],'pptx'=>[],'odt'=>[],'ods'=>[],'odp'=>[],
        'png'=>['image/png'],'jpg'=>['image/jpeg'],'jpeg'=>['image/jpeg'],'gif'=>['image/gif'],'webp'=>['image/webp'],'svg'=>['image/svg+xml'],
        'mp3'=>['audio/mpeg'],'mp4'=>['video/mp4'],'webm'=>['video/webm'],'ogg'=>['audio/ogg','video/ogg'],
        'zip'=>['application/zip','application/x-zip-compressed'],'csv'=>['text/csv','text/plain'],
    ];
    public function __construct(private readonly int $maxBytes=52428800) {}
    public function validate(string $originalName,string $mimeType,int $sizeBytes,bool $isPackage=false): string {
        $extension=strtolower(pathinfo($originalName,PATHINFO_EXTENSION));
        if ($extension===''||in_array($extension,$this->blocked,true)) { throw new \DomainException('File extension is not allowed.'); }
        if ($isPackage && $extension!=='zip') { throw new \DomainException('Package must be a zip file.'); }
        if (!isset($this->allowed[$extension])) { throw new \DomainException('File type is not allowed: '.$extension); }
        if ($sizeBytes<=0||$sizeBytes>$this->maxBytes) { throw new \DomainException('File size is outside the allowed limit.'); }
        $mimes=$this->allowed[$extension];
        if ($mimes!==[] && !in_array(strtolower($mimeType),$mimes,true)) { throw new \DomainException('File MIME type does not match extension.'); }
        if (str_contains(strtolower($mimeType),'php')||str_contains(strtolower($mimeType),'executable')) { throw new \DomainException('Executable MIME type is not allowed.'); }
        return $extension;
    }
    public function sanitizeName(string $originalName): string {
        $name=basename($originalName);
        $name=preg_replace('/[^A-Za-z0-9._-]+/','-',$name) ?? 'file';
        return trim($name,'.-')!==''?trim($name,'.-'):'file';
    }
}
