<?php
declare(strict_types=1);
namespace Pslms\Activities\Domain;
final class ExternalTracking {
    /** @param array<string,mixed> $lastEvent */
    public function __construct(
        public readonly int $shopId, public readonly int $activityId, public readonly int $courseId,
        public readonly int $customerId, public string $provider, public string $status='in_progress',
        public ?float $score=null, public ?float $maxScore=null, public string $suspendData='',
        public array $lastEvent=[], public readonly ?int $id=null,
    ) {
        if (!in_array($provider,['scorm','imscp','h5pactivity','lti','bigbluebuttonbn'],true)) { throw new \InvalidArgumentException('Invalid external provider.'); }
        if (!in_array($status,['in_progress','completed','passed','failed'],true)) { throw new \InvalidArgumentException('Invalid tracking status.'); }
    }
    public function isComplete(): bool { return in_array($this->status,['completed','passed'],true); }
}
