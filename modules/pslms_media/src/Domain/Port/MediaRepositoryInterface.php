<?php
declare(strict_types=1);
namespace Pslms\Media\Domain\Port;
use Pslms\Media\Domain\MediaItem;
use Pslms\Media\Domain\MediaProgress;
interface MediaRepositoryInterface {
    public function saveItem(MediaItem $item): int;
    public function findItem(int $shopId,int $mediaId): ?MediaItem;
    /** @return MediaItem[] */
    public function items(int $shopId,int $courseId,bool $onlyVisible=false): array;
    public function saveCaption(int $shopId,int $mediaId,string $language,string $label,string $vttUrl): int;
    /** @return array<int,array{language:string,label:string,vtt_url:string}> */
    public function captions(int $shopId,int $mediaId): array;
    public function saveProgress(MediaProgress $progress): void;
    public function findProgress(int $shopId,int $mediaId,int $customerId): ?MediaProgress;
    /** @return array<int,MediaProgress> indexed by media id */
    public function progressForCustomer(int $shopId,int $courseId,int $customerId): array;
    public function courseIdBySlug(int $shopId,string $slug): ?int;
    public function completeLinkedActivity(MediaItem $item,int $customerId): void;
}
