<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
final class QuestionGrader {
    /** Retorna null quando a correcao e manual, caso essay. */
    public function grade(Question $question,array $answer,float $mark): ?float {
        return match($question->type) {
            'multichoice'=>$this->gradeMultichoice($question,$answer,$mark),
            'truefalse'=>((bool)($answer['value']??false)===(bool)$question->correct['value'])?$mark:0.0,
            'shortanswer'=>$this->gradeShortAnswer($question,$answer,$mark),
            'numerical'=>$this->gradeNumerical($question,$answer,$mark),
            'matching'=>$this->gradeMatching($question,$answer,$mark),
            'essay'=>null,
            default=>throw new \DomainException('Unsupported question type.'),
        };
    }
    private function gradeMultichoice(Question $question,array $answer,float $mark): float {
        $correct=array_map('intval',$question->correct['choices']??[]);
        $selected=array_values(array_unique(array_map('intval',$answer['choices']??[])));
        if ($correct===[]||$selected===[]) { return 0.0; }
        if (empty($question->options['multiple'])) {
            return $selected===$correct?$mark:0.0;
        }
        $hits=count(array_intersect($selected,$correct));
        $misses=count(array_diff($selected,$correct));
        $fraction=max(0.0,($hits-$misses)/count($correct));
        return round($mark*$fraction,4);
    }
    private function gradeShortAnswer(Question $question,array $answer,float $mark): float {
        $given=mb_strtolower(trim((string)($answer['text']??'')));
        foreach (($question->correct['answers']??[]) as $accepted) {
            if ($given===mb_strtolower(trim((string)$accepted))) { return $mark; }
        }
        return 0.0;
    }
    private function gradeNumerical(Question $question,array $answer,float $mark): float {
        if (!isset($answer['value'])||!is_numeric($answer['value'])) { return 0.0; }
        $tolerance=(float)($question->correct['tolerance']??0);
        return abs((float)$answer['value']-(float)$question->correct['value'])<=$tolerance?$mark:0.0;
    }
    private function gradeMatching(Question $question,array $answer,float $mark): float {
        $pairs=$question->correct['pairs']??[];
        if ($pairs===[]) { return 0.0; }
        $given=$answer['pairs']??[];
        $hits=0;
        foreach ($pairs as $term=>$definition) {
            if (isset($given[$term]) && (string)$given[$term]===(string)$definition) { $hits++; }
        }
        return round($mark*($hits/count($pairs)),4);
    }
    /** @param Attempt[] $attempts */
    public function finalPercent(string $gradeMethod,array $attempts): ?float {
        $graded=array_values(array_filter($attempts,fn(Attempt $a):bool=>$a->status==='graded'));
        if ($graded===[]) { return null; }
        if ($gradeMethod==='latest') {
            usort($graded,fn(Attempt $a,Attempt $b):int=>$a->attemptNumber<=>$b->attemptNumber);
            return $graded[count($graded)-1]->percent;
        }
        if ($gradeMethod==='average') {
            return array_sum(array_map(fn(Attempt $a):float=>$a->percent,$graded))/count($graded);
        }
        return max(array_map(fn(Attempt $a):float=>$a->percent,$graded));
    }
}
