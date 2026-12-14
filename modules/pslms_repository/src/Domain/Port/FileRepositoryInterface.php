<?php
declare(strict_types=1);
namespace Pslms\Repository\Domain\Port;
use Pslms\Repository\Domain\FileRecord;
interface FileRepositoryInterface {
    public function saveFile(FileRecord $file): int;
    public function findFile(int $shopId,int $fileId): ?FileRecord;
    /** @return FileRecord[] */
    public function files(int $shopId,int $courseId,int $limit=200): array;
    public function recordUsage(int $shopId,int $fileId,int $courseId,?int $activityId,string $usageType): void;
    public function savePackage(int $shopId,?int $activityId,int $fileId,string $type,string $launchPath,string $extractedPath,array $manifest=[]): int;
    /** @return array{id:int,activity_id:?int,file_id:int,type:string,launch_path:string,extracted_path:string}|null */
    public function findPackage(int $shopId,int $packageId): ?array;
    /** @return array{id:int,activity_id:?int,file_id:int,type:string,launch_path:string,extracted_path:string}|null */
    public function findPackageByActivity(int $shopId,int $activityId): ?array;
}
