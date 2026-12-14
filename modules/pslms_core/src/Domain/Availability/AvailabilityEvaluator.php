<?php
declare(strict_types=1);
namespace Pslms\Core\Domain\Availability;
final class AvailabilityEvaluator {
    /** @param AvailabilityRule[] $rules */
    public function evaluate(array $rules, AvailabilityContext $context): AvailabilityDecision {
        foreach ($rules as $rule) {
            $decision = match ($rule->type) {
                AvailabilityRule::TYPE_DATE => $this->evaluateDate($rule, $context),
                AvailabilityRule::TYPE_PROFILE => $this->evaluateProfile($rule, $context),
                AvailabilityRule::TYPE_COMPLETION => $this->evaluateCompletion($rule, $context),
                AvailabilityRule::TYPE_GRADE => $this->evaluateGrade($rule, $context),
                AvailabilityRule::TYPE_GROUP => in_array((int)($rule->payload['group_id']??0),$context->groupIds,true)
                    ? AvailabilityDecision::allow() : AvailabilityDecision::deny('not_in_group'),
                AvailabilityRule::TYPE_GROUPING => in_array((string)($rule->payload['grouping']??''),$context->groupings,true)
                    ? AvailabilityDecision::allow() : AvailabilityDecision::deny('not_in_grouping'),
                default => AvailabilityDecision::deny('availability_rule_not_supported_yet'),
            };
            if (!$decision->allowed) { return $decision; }
        }
        return AvailabilityDecision::allow();
    }
    private function evaluateDate(AvailabilityRule $rule, AvailabilityContext $context): AvailabilityDecision {
        $from = isset($rule->payload['from']) && $rule->payload['from'] ? new \DateTimeImmutable((string) $rule->payload['from']) : null;
        $until = isset($rule->payload['until']) && $rule->payload['until'] ? new \DateTimeImmutable((string) $rule->payload['until']) : null;
        if ($from !== null && $context->now < $from) { return AvailabilityDecision::deny('not_started_yet'); }
        if ($until !== null && $context->now > $until) { return AvailabilityDecision::deny('already_finished'); }
        return AvailabilityDecision::allow();
    }
    private function evaluateCompletion(AvailabilityRule $rule, AvailabilityContext $context): AvailabilityDecision {
        $activityId=(int)($rule->payload['activity_id']??0);
        return in_array($activityId,$context->completedActivityIds,true)
            ? AvailabilityDecision::allow() : AvailabilityDecision::deny('activity_not_completed');
    }
    private function evaluateGrade(AvailabilityRule $rule, AvailabilityContext $context): AvailabilityDecision {
        $activityId=(int)($rule->payload['activity_id']??0);
        $min=(float)($rule->payload['min_percent']??0);
        $grade=$context->gradesByActivityId[$activityId]??null;
        return $grade!==null&&(float)$grade>=$min
            ? AvailabilityDecision::allow() : AvailabilityDecision::deny('grade_below_minimum');
    }
    private function evaluateProfile(AvailabilityRule $rule, AvailabilityContext $context): AvailabilityDecision {
        $expected = $rule->payload['expected'] ?? [];
        if (!is_array($expected)) { return AvailabilityDecision::deny('invalid_profile_rule'); }
        foreach ($expected as $key => $value) {
            if (!array_key_exists($key, $context->profile) || $context->profile[$key] !== $value) {
                return AvailabilityDecision::deny('profile_does_not_match');
            }
        }
        return AvailabilityDecision::allow();
    }
}
