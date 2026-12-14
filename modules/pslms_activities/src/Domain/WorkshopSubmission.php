<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class WorkshopSubmission {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public string $title, public string $content='', public string $fileUrl='',
        public readonly ?int $id=null,
    ) { if (trim($title)==='') { throw new \InvalidArgumentException('Workshop submission title is required.'); } }
}
