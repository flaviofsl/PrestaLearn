<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
final class Quiz {
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $sectionId,
        public string $title, public string $intro='', public int $timeLimitMinutes=0,
        public int $maxAttempts=0, public float $passPercent=50.0, public string $gradeMethod='highest',
        public bool $shuffleQuestions=false, public bool $visible=true, public readonly ?int $id=null,
    ) {
        if (trim($title)==='') { throw new \InvalidArgumentException('Quiz title is required.'); }
        if (!in_array($gradeMethod,['highest','latest','average'],true)) { throw new \InvalidArgumentException('Invalid grade method.'); }
        if ($passPercent<0||$passPercent>100||$timeLimitMinutes<0||$maxAttempts<0) { throw new \InvalidArgumentException('Invalid quiz limits.'); }
    }
    public string $behaviour='deferredfeedback';
    public function setBehaviour(string $behaviour): void {
        if (!in_array($behaviour,['adaptive','adaptivenopenalty','deferredcbm','deferredfeedback','immediatecbm','immediatefeedback','informationitem','interactive','interactivecountback','manualgraded'],true)) {
            throw new \InvalidArgumentException('Invalid question behaviour.');
        }
        $this->behaviour=$behaviour;
    }
}
