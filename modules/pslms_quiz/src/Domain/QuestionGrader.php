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
            'description'=>0.0,
            'calculated','calculatedsimple'=>$this->gradeCalculated($question,$answer,$mark),
            'calculatedmulti'=>$this->gradeCalculatedMulti($question,$answer,$mark),
            'ddimageortext','ddmarker','ddwtos','gapselect'=>$this->gradePlacements($question,$answer,$mark),
            'multianswer'=>$this->gradeMultiAnswer($question,$answer,$mark),
            'ordering'=>$this->gradeOrdering($question,$answer,$mark),
            'randomsamatch'=>$this->gradeMatching($question,$answer,$mark),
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
    private function gradeCalculated(Question $question,array $answer,float $mark): float {
        if (!isset($answer['value'])||!is_numeric($answer['value'])) { return 0.0; }
        $expected=$this->evaluateFormula((string)$question->correct['formula'],$question->options['variables']??[]);
        $tolerance=(float)($question->correct['tolerance']??0.01);
        return abs((float)$answer['value']-$expected)<=$tolerance?$mark:0.0;
    }
    private function gradeCalculatedMulti(Question $question,array $answer,float $mark): float {
        $expected=$this->evaluateFormula((string)$question->correct['formula'],$question->options['variables']??[]);
        $selected=array_map('intval',$answer['choices']??[]);
        if ($selected===[]) { return 0.0; }
        $choice=$question->options['choices'][$selected[0]]??null;
        if (is_string($choice) && str_contains($choice,'{')) {
            $choice=$this->evaluateFormula($choice,$question->options['variables']??[]);
        }
        $tolerance=(float)($question->correct['tolerance']??0.01);
        return is_numeric($choice)&&abs((float)$choice-$expected)<=$tolerance?$mark:0.0;
    }
    /** Formula segura: variaveis {a}, numeros e + - * / ( ). Sem eval. */
    public function evaluateFormula(string $formula,array $variables): float {
        $expr=preg_replace_callback('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',function(array $m) use ($variables): string {
            if (!isset($variables[$m[1]])||!is_numeric($variables[$m[1]])) { throw new \DomainException('Missing formula variable: '.$m[1]); }
            return '('.(float)$variables[$m[1]].')';
        },$formula) ?? '';
        if (!preg_match('/^[0-9.+\-*\/() ]+$/',$expr)) { throw new \DomainException('Invalid calculated formula.'); }
        $tokens=[]; $i=0; $len=strlen($expr);
        while ($i<$len) {
            $ch=$expr[$i];
            if (ctype_space($ch)) { $i++; continue; }
            if (str_contains('+-*/()',$ch)) { $tokens[]=$ch; $i++; continue; }
            if (preg_match('/\G[0-9]*\.?[0-9]+/',$expr,$m,0,$i)) { $tokens[]=(float)$m[0]; $i+=strlen($m[0]); continue; }
            throw new \DomainException('Invalid calculated formula.');
        }
        $pos=0;
        $parseExpr=function() use (&$parseExpr,&$parseTerm,&$tokens,&$pos): float {
            $value=$parseTerm();
            while (isset($tokens[$pos])&&in_array($tokens[$pos],['+','-'],true)) {
                $op=$tokens[$pos++]; $rhs=$parseTerm();
                $value=$op==='+'?$value+$rhs:$value-$rhs;
            }
            return $value;
        };
        $parseTerm=function() use (&$parseFactor,&$tokens,&$pos): float {
            $value=$parseFactor();
            while (isset($tokens[$pos])&&in_array($tokens[$pos],['*','/'],true)) {
                $op=$tokens[$pos++]; $rhs=$parseFactor();
                if ($op==='/'&&$rhs==0.0) { throw new \DomainException('Division by zero in calculated formula.'); }
                $value=$op==='*'?$value*$rhs:$value/$rhs;
            }
            return $value;
        };
        $parseFactor=function() use (&$parseExpr,&$parseFactor,&$tokens,&$pos): float {
            if (!isset($tokens[$pos])) { throw new \DomainException('Invalid calculated formula.'); }
            if ($tokens[$pos]==='-') { $pos++; return -$parseFactor(); }
            if ($tokens[$pos]==='(') { $pos++; $value=$parseExpr(); if (($tokens[$pos]??null)!==')') { throw new \DomainException('Invalid calculated formula.'); } $pos++; return $value; }
            if (is_float($tokens[$pos])||is_int($tokens[$pos])) { return (float)$tokens[$pos++]; }
            throw new \DomainException('Invalid calculated formula.');
        };
        $result=$parseExpr();
        if ($pos!==count($tokens)) { throw new \DomainException('Invalid calculated formula.'); }
        return $result;
    }
    private function gradePlacements(Question $question,array $answer,float $mark): float {
        $placements=$question->correct['placements']??[];
        if ($placements===[]) { return 0.0; }
        $given=$answer['placements']??[];
        $hits=0;
        foreach ($placements as $zone=>$expected) {
            $actual=$given[$zone]??null;
            if (is_array($expected)&&isset($expected['x'],$expected['y'])) {
                $radius=(float)($expected['radius']??0.05);
                if (is_array($actual)&&isset($actual['x'],$actual['y'])
                    &&hypot((float)$actual['x']-(float)$expected['x'],(float)$actual['y']-(float)$expected['y'])<=$radius) { $hits++; }
            } elseif ((string)$actual===(string)$expected) { $hits++; }
        }
        return round($mark*($hits/count($placements)),4);
    }
    private function gradeMultiAnswer(Question $question,array $answer,float $mark): float {
        $subquestions=$question->correct['subquestions']??[];
        if ($subquestions===[]) { return 0.0; }
        $given=$answer['subanswers']??[];
        $hits=0;
        foreach ($subquestions as $index=>$sub) {
            $actual=mb_strtolower(trim((string)($given[$index]??'')));
            foreach ((array)($sub['answers']??[]) as $accepted) {
                if ($actual===mb_strtolower(trim((string)$accepted))) { $hits++; break; }
            }
        }
        return round($mark*($hits/count($subquestions)),4);
    }
    private function gradeOrdering(Question $question,array $answer,float $mark): float {
        $expected=array_values($question->correct['order']??$question->options['items']??[]);
        $given=array_values($answer['order']??[]);
        if ($expected===[]||count($given)!==count($expected)) { return 0.0; }
        $hits=0;
        foreach ($expected as $index=>$item) {
            if ((string)($given[$index]??'')===(string)$item) { $hits++; }
        }
        return round($mark*($hits/count($expected)),4);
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
