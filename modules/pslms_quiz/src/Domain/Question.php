<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
final class Question {
    /** @param array<string,mixed> $options @param array<string,mixed> $correct */
    public function __construct(
        public readonly int $shopId, public readonly int $courseId, public readonly int $categoryId,
        public string $type, public string $title, public string $questionText,
        public array $options=[], public array $correct=[], public float $defaultMark=1.0,
        public string $feedback='', public readonly ?int $id=null,
    ) {
        if (!in_array($type,['multichoice','truefalse','shortanswer','numerical','matching','essay'],true)) { throw new \InvalidArgumentException('Unsupported question type.'); }
        if (trim($title)===''||trim($questionText)===''||$defaultMark<=0) { throw new \InvalidArgumentException('Invalid question.'); }
        $this->validateShape();
    }
    private function validateShape(): void {
        if ($this->type==='multichoice') {
            if (empty($this->options['choices'])||!is_array($this->options['choices'])||count($this->options['choices'])<2) { throw new \InvalidArgumentException('Multichoice requires at least two choices.'); }
            if (empty($this->correct['choices'])||!is_array($this->correct['choices'])) { throw new \InvalidArgumentException('Multichoice requires correct choices.'); }
        }
        if ($this->type==='truefalse' && !isset($this->correct['value'])) { throw new \InvalidArgumentException('Truefalse requires correct value.'); }
        if ($this->type==='shortanswer' && (empty($this->correct['answers'])||!is_array($this->correct['answers']))) { throw new \InvalidArgumentException('Shortanswer requires accepted answers.'); }
        if ($this->type==='numerical' && !isset($this->correct['value'])) { throw new \InvalidArgumentException('Numerical requires correct value.'); }
        if ($this->type==='matching' && (empty($this->correct['pairs'])||!is_array($this->correct['pairs']))) { throw new \InvalidArgumentException('Matching requires pairs.'); }
    }
}
