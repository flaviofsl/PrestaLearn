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
        if (!in_array($type,['multichoice','truefalse','shortanswer','numerical','matching','essay','calculated','calculatedmulti','calculatedsimple','ddimageortext','ddmarker','ddwtos','description','gapselect','multianswer','ordering','randomsamatch'],true)) { throw new \InvalidArgumentException('Unsupported question type.'); }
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
        if (in_array($this->type,['matching','randomsamatch'],true) && (empty($this->correct['pairs'])||!is_array($this->correct['pairs']))) { throw new \InvalidArgumentException('Matching requires pairs.'); }
        if (in_array($this->type,['calculated','calculatedsimple'],true) && empty($this->correct['formula'])) { throw new \InvalidArgumentException('Calculated requires formula.'); }
        if ($this->type==='calculatedmulti' && (empty($this->options['choices'])||empty($this->correct['formula']))) { throw new \InvalidArgumentException('Calculated multichoice requires choices and formula.'); }
        if (in_array($this->type,['ddimageortext','ddmarker','ddwtos','gapselect'],true) && empty($this->correct['placements'])) { throw new \InvalidArgumentException('Drag/drop or gapselect requires placements.'); }
        if ($this->type==='multianswer' && empty($this->correct['subquestions'])) { throw new \InvalidArgumentException('Multianswer requires subquestions.'); }
        if ($this->type==='ordering' && (empty($this->options['items'])||count($this->options['items'])<2)) { throw new \InvalidArgumentException('Ordering requires at least two items.'); }
    }
}
