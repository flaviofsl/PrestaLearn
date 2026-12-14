<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class AssignSubmission {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public string $text='', public string $fileUrl='',
        public string $status='submitted', public ?float $grade=null, public string $feedback='', public ?int $fileId=null,
        public readonly ?int $id=null,
    ) { if (!in_array($status,['submitted','graded','returned'],true)) { throw new \InvalidArgumentException('Invalid submission status.'); } }
}
