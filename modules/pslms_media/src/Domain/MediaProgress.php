<?php
declare(strict_types=1);
namespace Pslms\Media\Domain;
final class MediaProgress {
    public function __construct(
        public readonly int $shopId, public readonly int $mediaId, public readonly int $courseId,
        public readonly int $customerId, public float $positionSeconds=0.0, public float $maxPositionSeconds=0.0,
        public float $durationSeconds=0.0, public float $percent=0.0, public bool $completed=false,
        public readonly ?int $id=null,
    ) {}
}
