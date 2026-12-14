<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class ForumPost {
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $topicId,
        public readonly int $customerId, public string $message, public bool $visible=true, public readonly ?int $id=null,
    ) { if (trim($message)==='') { throw new \InvalidArgumentException('Forum message is required.'); } }
}
