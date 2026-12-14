<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
final class CompletionSnapshot {
    /**
     * @param int[] $completedActivityIds
     * @param int[] $passedQuizIds
     * @param int[] $completedMediaIds
     */
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $customerId,
        public readonly ?int $enrolmentId, public readonly bool $enrolmentActive,
        public readonly int $completableActivities, public readonly array $completedActivityIds,
        public readonly ?float $gradePercent, public readonly array $passedQuizIds,
        public readonly array $completedMediaIds, public readonly int $daysSinceEnrolment,
        public readonly bool $manualApproved=false,
    ) {}
    public function activityPercent(): float {
        if ($this->completableActivities<=0) { return 100.0; }
        return round((count(array_unique($this->completedActivityIds))/$this->completableActivities)*100,4);
    }
}
