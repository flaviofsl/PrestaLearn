<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class ForumTopic {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public string $subject, public bool $visible=true, public readonly ?int $id=null,
    ) { if (trim($subject)==='') { throw new \InvalidArgumentException('Forum subject is required.'); } }
}
