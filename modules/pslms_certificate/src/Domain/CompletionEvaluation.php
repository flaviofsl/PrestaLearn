<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
final class CompletionEvaluation {
    /** @param string[] $missing */
    public function __construct(
        public readonly bool $completed, public readonly array $missing,
        public readonly float $activityPercent, public readonly ?float $gradePercent,
    ) {}
}
