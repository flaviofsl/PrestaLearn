<?php
declare(strict_types=1);
namespace Pslms\Media\Domain;
final class MediaItem {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $sectionId,
        public readonly ?int $activityId, public string $title, public string $kind,
        public string $sourceType, public ?int $fileId=null, public string $sourceUrl='',
        public string $posterUrl='', public int $durationSeconds=0, public float $completionPercent=90.0,
        public bool $visible=true, public readonly ?int $id=null,
    ) {
        if (trim($title)==='') { throw new \InvalidArgumentException('Media title is required.'); }
        if (!in_array($kind,['video','audio'],true)) { throw new \InvalidArgumentException('Invalid media kind.'); }
        if (!in_array($sourceType,['file','url','youtube','vimeo'],true)) { throw new \InvalidArgumentException('Invalid media source type.'); }
        if ($sourceType==='file' && ($fileId===null||$fileId<=0)) { throw new \InvalidArgumentException('File media requires file_id from pslms_repository.'); }
        if ($sourceType!=='file' && !preg_match('#^https?://#i',$sourceUrl)) { throw new \InvalidArgumentException('Media source URL is required.'); }
        if ($completionPercent<=0||$completionPercent>100) { throw new \InvalidArgumentException('Invalid completion percent.'); }
    }
}
