<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
final class Attempt {
    /** @param int[] $questionOrder */
    public function __construct(
        public readonly int $shopId, public readonly int $quizId, public readonly int $courseId,
        public readonly int $customerId, public int $attemptNumber=1, public string $status='in_progress',
        public ?\DateTimeImmutable $startedAt=null, public ?\DateTimeImmutable $submittedAt=null,
        public float $grade=0.0, public float $maxGrade=0.0, public float $percent=0.0,
        public array $questionOrder=[], public readonly ?int $id=null,
    ) {
        if (!in_array($status,['in_progress','submitted','graded'],true)) { throw new \InvalidArgumentException('Invalid attempt status.'); }
    }
    public function passed(Quiz $quiz): bool { return $this->status==='graded' && $this->percent>=$quiz->passPercent; }
}
