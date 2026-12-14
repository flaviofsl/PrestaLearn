<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
final class CompletionRule {
    /**
     * @param int[] $requiredActivityIds
     * @param int[] $requiredQuizIds
     * @param int[] $requiredMediaIds
     */
    public function __construct(
        public readonly int $shopId, public readonly int $courseId,
        public float $activityPercent=100.0, public ?float $minGradePercent=null,
        public int $minDays=0, public bool $manualApproval=false, public bool $studentCanComplete=false,
        public bool $autoIssue=true, public array $requiredActivityIds=[], public array $requiredQuizIds=[],
        public array $requiredMediaIds=[], public readonly ?int $id=null,
    ) {
        if ($activityPercent<0||$activityPercent>100) { throw new \InvalidArgumentException('Invalid activity percent.'); }
        if ($minGradePercent!==null&&($minGradePercent<0||$minGradePercent>100)) { throw new \InvalidArgumentException('Invalid grade percent.'); }
    }
}
