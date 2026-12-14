<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
final class Answer {
    /** @param array<string,mixed> $answer */
    public function __construct(
        public readonly int $shopId, public readonly int $attemptId, public readonly int $questionId,
        public readonly array $answer, public float $markAwarded=0.0, public bool $graded=true,
        public string $feedback='', public readonly ?int $id=null,
    ) {}
}
