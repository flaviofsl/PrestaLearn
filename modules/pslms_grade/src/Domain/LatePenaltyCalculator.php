<?php
declare(strict_types=1);
namespace Pslms\Grade\Domain;
/** Penalidade por atraso: percentual por dia, teto e carencia. */
final class LatePenaltyCalculator {
    public function apply(float $grade,float $maxGrade,?\DateTimeImmutable $dueAt,?\DateTimeImmutable $submittedAt,float $percentPerDay=5.0,float $maxPenaltyPercent=50.0,int $graceDays=0): array {
        if ($dueAt===null||$submittedAt===null||$submittedAt<=$dueAt) {
            return ['grade'=>$grade,'penalty_percent'=>0.0,'late_days'=>0];
        }
        $lateDays=(int)ceil(($submittedAt->getTimestamp()-$dueAt->getTimestamp())/86400);
        $chargeable=max(0,$lateDays-$graceDays);
        $penalty=min($maxPenaltyPercent,$chargeable*$percentPerDay);
        $final=max(0.0,$grade-($maxGrade*$penalty/100));
        return ['grade'=>round($final,4),'penalty_percent'=>$penalty,'late_days'=>$lateDays];
    }
}
