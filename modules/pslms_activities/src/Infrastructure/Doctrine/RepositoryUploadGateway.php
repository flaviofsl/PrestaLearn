<?php
declare(strict_types=1);
namespace Pslms\Activities\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
/** Ponte por contrato de tabela com pslms_repository, sem acoplar classes entre modulos. */
final class RepositoryUploadGateway {
    public function __construct(private readonly Connection $connection) {}
    public function storeAssignUpload(int $shopId,int $courseId,int $customerId,array $uploadedFile): ?int {
        if (($uploadedFile['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK || empty($uploadedFile['tmp_name']) || !is_file((string)$uploadedFile['tmp_name'])) {
            return null;
        }
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_file'")===false) {
            throw new \DomainException('Install pslms_repository to upload files.');
        }
        $originalName=basename((string)($uploadedFile['name']??'file'));
        $extension=strtolower(pathinfo($originalName,PATHINFO_EXTENSION));
        $blocked=['php','phtml','phar','exe','sh','bat','cmd','com','msi','dll','so'];
        if ($extension===''||in_array($extension,$blocked,true)) { throw new \DomainException('File extension is not allowed.'); }
        $tmpPath=(string)$uploadedFile['tmp_name'];
        $size=(int)filesize($tmpPath);
        if ($size<=0||$size>52428800) { throw new \DomainException('File size is outside the allowed limit.'); }
        $mime=mime_content_type($tmpPath) ?: 'application/octet-stream';
        if (str_contains(strtolower($mime),'php')||str_contains(strtolower($mime),'executable')) { throw new \DomainException('Executable file is not allowed.'); }
        $sha256=hash_file('sha256',$tmpPath);
        if ($sha256===false) { throw new \DomainException('Cannot hash uploaded file.'); }
        $storedName=$sha256.'.'.$extension;
        $root=defined('_PS_ROOT_DIR_')?_PS_ROOT_DIR_:sys_get_temp_dir();
        $directory=rtrim($root,'/').'/var/pslms_files/'.$shopId;
        if (!is_dir($directory) && !mkdir($directory,0775,true) && !is_dir($directory)) { throw new \DomainException('Cannot create storage directory.'); }
        $destination=$directory.'/'.$storedName;
        if (!is_file($destination) && !copy($tmpPath,$destination)) { throw new \DomainException('Cannot store uploaded file.'); }
        $this->connection->insert(_DB_PREFIX_.'pslms_file',[
            'id_shop'=>$shopId,'course_id'=>$courseId,'owner_customer_id'=>$customerId,'context'=>'assign_submission',
            'original_name'=>preg_replace('/[^A-Za-z0-9._-]+/','-',$originalName) ?? 'file',
            'stored_name'=>$storedName,'mime_type'=>$mime,'size_bytes'=>$size,'sha256'=>$sha256,'scan_status'=>'pending',
            'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);
        return (int)$this->connection->lastInsertId();
    }
    /** @return array{launch_path:string}|null */
    public function packageLaunch(int $shopId,int $packageId): ?array {
        if ($this->connection->fetchOne("SHOW TABLES LIKE '"._DB_PREFIX_."pslms_package'")===false) { return null; }
        $row=$this->connection->fetchAssociative('SELECT launch_path FROM '._DB_PREFIX_.'pslms_package WHERE id_shop=? AND id_pslms_package=?',[$shopId,$packageId]);
        return $row===false?null:['launch_path'=>(string)$row['launch_path']];
    }
}
