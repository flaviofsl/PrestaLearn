<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
final class Certificate {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $customerId,
        public readonly int $completionId, public string $publicCode, public string $studentName,
        public string $courseTitle, public ?int $workloadMinutes, public string $completedAt,
        public string $issuedAt, public ?float $gradePercent=null, public ?int $templateId=null,
        public int $templateVersion=1, public string $status='issued', public string $revokeReason='',
        public ?int $replacedById=null, public readonly ?int $id=null,
    ) {
        if (!in_array($status,['issued','revoked','replaced'],true)) { throw new \InvalidArgumentException('Invalid certificate status.'); }
    }
}
