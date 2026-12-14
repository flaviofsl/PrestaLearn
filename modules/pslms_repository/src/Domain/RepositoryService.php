<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain;
use Pslms\Repository\Domain\Port\AuditLoggerInterface;
use Pslms\Repository\Domain\Port\FileRepositoryInterface;
final class RepositoryService {
    public function __construct(
        private readonly FileRepositoryInterface $repository,
        private readonly UploadValidator $validator,
        private readonly PackageExtractor $extractor,
        private readonly ScormManifestParser $manifestParser,
        private readonly AuditLoggerInterface $audit,
        private readonly string $storageRoot='',
    ) {}
    public function storageRoot(): string {
        if ($this->storageRoot!=='') { return rtrim($this->storageRoot,'/'); }
        $root=defined('_PS_ROOT_DIR_')?_PS_ROOT_DIR_:sys_get_temp_dir();
        return rtrim($root,'/').'/var/pslms_files';
    }
    public function storeUpload(int $shopId,int $courseId,?int $ownerCustomerId,string $context,string $tmpPath,string $originalName,string $mimeType,?int $actorId): FileRecord {
        $size=is_file($tmpPath)?(int)filesize($tmpPath):0;
        $isPackage=in_array($context,['scorm_package','h5p_package'],true);
        $extension=$this->validator->validate($originalName,$mimeType,$size,$isPackage);
        $sha256=hash_file('sha256',$tmpPath);
        if ($sha256===false) { throw new \DomainException('Cannot hash uploaded file.'); }
        $storedName=$sha256.'.'.$extension;
        $directory=$this->storageRoot().'/'.$shopId;
        if (!is_dir($directory) && !mkdir($directory,0775,true) && !is_dir($directory)) { throw new \DomainException('Cannot create storage directory.'); }
        $destination=$directory.'/'.$storedName;
        if (!is_file($destination)) {
            if (!copy($tmpPath,$destination)) { throw new \DomainException('Cannot store uploaded file.'); }
        }
        $record=new FileRecord($shopId,$courseId,$ownerCustomerId,$context,$this->validator->sanitizeName($originalName),$storedName,$mimeType,$size,$sha256,'pending');
        $id=$this->repository->saveFile($record);
        $this->audit->log($shopId,$ownerCustomerId!==null?'customer':'employee',$actorId,'repository.file_uploaded','file',$id,['context'=>$context,'course_id'=>$courseId]);
        return new FileRecord($shopId,$courseId,$ownerCustomerId,$context,$record->originalName,$storedName,$mimeType,$size,$sha256,'pending',$id);
    }
    /** @return array{package_id:int,launch_path:string,file:FileRecord} */
    public function storePackage(int $shopId,int $courseId,?int $activityId,string $type,string $tmpPath,string $originalName,string $mimeType,?int $actorId): array {
        if (!in_array($type,['scorm','h5p'],true)) { throw new \DomainException('Invalid package type.'); }
        $file=$this->storeUpload($shopId,$courseId,null,$type==='scorm'?'scorm_package':'h5p_package',$tmpPath,$originalName,$mimeType,$actorId);
        $extractedRelative=$shopId.'/packages/'.$file->sha256;
        $extractedAbsolute=$this->storageRoot().'/'.$extractedRelative;
        $files=$this->extractor->extract($this->storageRoot().'/'.$shopId.'/'.$file->storedName,$extractedAbsolute);
        $launch=$this->manifestParser->findLaunchInDirectory($extractedAbsolute);
        if ($launch===null) { throw new \DomainException('Package launch file was not found.'); }
        $this->extractor->assertSafePath($launch);
        $packageId=$this->repository->savePackage($shopId,$activityId,$file->id??0,$type,$launch,$extractedRelative,['files'=>$files]);
        if ($activityId!==null) { $this->repository->recordUsage($shopId,$file->id??0,$courseId,$activityId,$type.'_package'); }
        $this->audit->log($shopId,'employee',$actorId,'repository.package_stored','package',$packageId,['type'=>$type,'activity_id'=>$activityId]);
        return ['package_id'=>$packageId,'launch_path'=>$launch,'file'=>$file];
    }
    public function absolutePath(FileRecord $file): string {
        return $this->storageRoot().'/'.$file->shopId.'/'.$file->storedName;
    }
}
