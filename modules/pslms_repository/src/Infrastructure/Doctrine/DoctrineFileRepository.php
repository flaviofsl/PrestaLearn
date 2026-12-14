<?php
declare(strict_types=1);
namespace Pslms\Repository\Infrastructure\Doctrine;
use Doctrine\DBAL\Connection;
use Pslms\Repository\Domain\FileRecord;
use Pslms\Repository\Domain\Port\FileRepositoryInterface;
final class DoctrineFileRepository implements FileRepositoryInterface {
    public function __construct(private readonly Connection $connection) {}
    public function saveFile(FileRecord $f): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_file',['id_shop'=>$f->shopId,'course_id'=>$f->courseId,'owner_customer_id'=>$f->ownerCustomerId,'context'=>$f->context,'original_name'=>$f->originalName,'stored_name'=>$f->storedName,'mime_type'=>$f->mimeType,'size_bytes'=>$f->sizeBytes,'sha256'=>$f->sha256,'scan_status'=>$f->scanStatus,'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function findFile(int $shopId,int $fileId): ?FileRecord {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_file WHERE id_shop=? AND id_pslms_file=?',[$shopId,$fileId]);
        return $row===false?null:$this->hydrate($row);
    }
    public function files(int $shopId,int $courseId,int $limit=200): array {
        $rows=$this->connection->fetchAllAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_file WHERE id_shop=? AND course_id=? ORDER BY created_at DESC LIMIT '.max(1,min(1000,$limit)),[$shopId,$courseId]);
        return array_map(fn(array $r):FileRecord=>$this->hydrate($r),$rows);
    }
    public function recordUsage(int $shopId,int $fileId,int $courseId,?int $activityId,string $usageType): void {
        $this->connection->executeStatement('INSERT IGNORE INTO '._DB_PREFIX_.'pslms_file_usage (id_shop,file_id,course_id,activity_id,usage_type,created_at) VALUES (?,?,?,?,?,?)',[$shopId,$fileId,$courseId,$activityId,$usageType,(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
    }
    public function savePackage(int $shopId,?int $activityId,int $fileId,string $type,string $launchPath,string $extractedPath,array $manifest=[]): int {
        $this->connection->insert(_DB_PREFIX_.'pslms_package',['id_shop'=>$shopId,'activity_id'=>$activityId,'file_id'=>$fileId,'type'=>$type,'launch_path'=>$launchPath,'extracted_path'=>$extractedPath,'manifest_json'=>json_encode($manifest,JSON_THROW_ON_ERROR),'created_at'=>(new \DateTimeImmutable())->format('Y-m-d H:i:s')]);
        return (int)$this->connection->lastInsertId();
    }
    public function findPackage(int $shopId,int $packageId): ?array {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_package WHERE id_shop=? AND id_pslms_package=?',[$shopId,$packageId]);
        return $row===false?null:$this->hydratePackage($row);
    }
    public function findPackageByActivity(int $shopId,int $activityId): ?array {
        $row=$this->connection->fetchAssociative('SELECT * FROM '._DB_PREFIX_.'pslms_package WHERE id_shop=? AND activity_id=? ORDER BY created_at DESC',[$shopId,$activityId]);
        return $row===false?null:$this->hydratePackage($row);
    }
    private function hydrate(array $r): FileRecord { return new FileRecord((int)$r['id_shop'],(int)$r['course_id'],isset($r['owner_customer_id'])?(int)$r['owner_customer_id']:null,(string)$r['context'],(string)$r['original_name'],(string)$r['stored_name'],(string)$r['mime_type'],(int)$r['size_bytes'],(string)$r['sha256'],(string)$r['scan_status'],(int)$r['id_pslms_file']); }
    private function hydratePackage(array $r): array { return ['id'=>(int)$r['id_pslms_package'],'activity_id'=>isset($r['activity_id'])?(int)$r['activity_id']:null,'file_id'=>(int)$r['file_id'],'type'=>(string)$r['type'],'launch_path'=>(string)$r['launch_path'],'extracted_path'=>(string)$r['extracted_path']]; }
}
