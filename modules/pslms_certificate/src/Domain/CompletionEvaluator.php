<?php
declare(strict_types=1);
namespace Pslms\Certificate\Domain;
final class CompletionEvaluator {
    public function evaluate(CompletionRule $rule,CompletionSnapshot $snapshot): CompletionEvaluation {
        $missing=[];
        if (!$snapshot->enrolmentActive) { $missing[]='active_enrolment'; }
        if ($snapshot->activityPercent()<$rule->activityPercent) { $missing[]='activity_percent'; }
        foreach ($rule->requiredActivityIds as $id) {
            if (!in_array($id,$snapshot->completedActivityIds,true)) { $missing[]='activity:'.$id; }
        }
        if ($rule->minGradePercent!==null&&($snapshot->gradePercent===null||$snapshot->gradePercent<$rule->minGradePercent)) { $missing[]='grade_percent'; }
        foreach ($rule->requiredQuizIds as $id) {
            if (!in_array($id,$snapshot->passedQuizIds,true)) { $missing[]='quiz:'.$id; }
        }
        foreach ($rule->requiredMediaIds as $id) {
            if (!in_array($id,$snapshot->completedMediaIds,true)) { $missing[]='media:'.$id; }
        }
        if ($snapshot->daysSinceEnrolment<$rule->minDays) { $missing[]='min_days'; }
        if ($rule->manualApproval&&!$snapshot->manualApproved) { $missing[]='manual_approval'; }
        return new CompletionEvaluation($missing===[],$missing,$snapshot->activityPercent(),$snapshot->gradePercent);
    }
}
