<?php
declare(strict_types=1);
namespace Pslms\Quiz\Domain;
/** Comportamentos de tentativa do Moodle traduzidos para regra de nota. */
final class BehaviourCalculator {
    /**
     * @param array<string,mixed> $answer pode trazer tries, certainty (1-3) e hints_used
     * @return array{mark:float,feedback_mode:string,penalty:float}
     */
    public function apply(string $behaviour,?float $awarded,float $maxMark,array $answer): array {
        if ($awarded===null) {
            return ['mark'=>0.0,'feedback_mode'=>'manual','penalty'=>0.0];
        }
        $penalty=0.0;
        $feedbackMode='deferred';
        if (in_array($behaviour,['immediatefeedback','immediatecbm','interactive','interactivecountback','adaptive','adaptivenopenalty'],true)) {
            $feedbackMode='immediate';
        }
        if ($behaviour==='adaptive') {
            $tries=max(1,(int)($answer['tries']??1));
            $penalty=min($awarded,($tries-1)*0.1*$maxMark);
        }
        if (in_array($behaviour,['interactive','interactivecountback'],true)) {
            $hints=max(0,(int)($answer['hints_used']??0));
            $penalty=min($awarded,$hints*0.1*$maxMark);
        }
        $mark=max(0.0,$awarded-$penalty);
        if (in_array($behaviour,['deferredcbm','immediatecbm'],true)) {
            $certainty=max(1,min(3,(int)($answer['certainty']??1)));
            $correct=$awarded>=$maxMark*0.999;
            $mark=match(true) {
                $correct&&$certainty===3=>$maxMark*1.5,
                $correct&&$certainty===2=>$maxMark*1.25,
                $correct=>$maxMark,
                !$correct&&$certainty===3=>-2.0*$maxMark,
                !$correct&&$certainty===2=>-0.5*$maxMark,
                default=>0.0,
            };
            $penalty=$awarded-$mark;
        }
        if ($behaviour==='informationitem') {
            $mark=0.0; $feedbackMode='information';
        }
        return ['mark'=>round($mark,4),'feedback_mode'=>$feedbackMode,'penalty'=>round($penalty,4)];
    }
}
