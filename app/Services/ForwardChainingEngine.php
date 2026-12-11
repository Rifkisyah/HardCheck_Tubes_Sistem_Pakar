<?php

namespace App\Services;

final class ForwardChainingEngine
{
    public function __construct(private readonly CertaintyFactorCalculator $calculator) {}

    /**
     * @param list<array{id: int, code: string, label: string, cf_user: float}> $initialFacts
     * @param list<array{
     *     id: int,
     *     condition_symptom_ids: list<int>,
     *     condition_operator: 'and'|'or',
     *     conclusion_symptom_id: int,
     *     conclusion_code: string,
     *     conclusion_label: string,
     *     cf_expert: float
     * }> $rules
     * @return array{
     *     format: string,
     *     status: string,
     *     initial_facts: list<array{id: int, code: string, label: string, cf_user: float}>,
     *     new_facts: list<array{id: int, code: string, label: string, cf_user: float}>,
     *     process_steps: list<array{from: string, to: string}>
     * }
     */
    public function derive(array $initialFacts, array $rules): array
    {
        $factsBySymptomId = [];

        foreach ($initialFacts as $fact) {
            $factsBySymptomId[$fact['id']] = $fact;
        }

        $initialSymptomIds = array_fill_keys(array_keys($factsBySymptomId), true);
        $derivedFactsBySymptomId = [];
        $contributionByRuleId = [];
        $contributionsByConclusionId = [];
        $processStepsByRuleId = [];
        $maximumPasses = max(1, count($rules) + 1);

        for ($pass = 0; $pass < $maximumPasses; $pass++) {
            $factUpdated = false;

            foreach ($rules as $rule) {
                if (isset($initialSymptomIds[$rule['conclusion_symptom_id']])) {
                    continue;
                }

                $premiseFacts = [];
                $allPremisesAvailable = true;

                foreach ($rule['condition_symptom_ids'] as $conditionSymptomId) {
                    if (! isset($factsBySymptomId[$conditionSymptomId])) {
                        $allPremisesAvailable = false;

                        continue;
                    }

                    $premiseFacts[] = $factsBySymptomId[$conditionSymptomId];
                }

                if ($premiseFacts === [] || ($rule['condition_operator'] === 'and' && ! $allPremisesAvailable)) {
                    continue;
                }

                $premiseCf = $rule['condition_operator'] === 'or'
                    ? max(array_column($premiseFacts, 'cf_user'))
                    : min(array_column($premiseFacts, 'cf_user'));
                $ruleContribution = $this->calculator->calculateEvidence($premiseCf, $rule['cf_expert']);
                $previousRuleContribution = $contributionByRuleId[$rule['id']] ?? 0.0;

                if ($ruleContribution <= $previousRuleContribution) {
                    continue;
                }

                $contributionByRuleId[$rule['id']] = $ruleContribution;
                $contributionsByConclusionId[$rule['conclusion_symptom_id']][$rule['id']] = $ruleContribution;
                $combined = $this->calculator->combine(
                    array_values($contributionsByConclusionId[$rule['conclusion_symptom_id']]),
                );
                $derivedCf = (float) ($combined['cf'] ?? 0.0);
                $currentCf = $factsBySymptomId[$rule['conclusion_symptom_id']]['cf_user'] ?? 0.0;

                if ($derivedCf <= $currentCf) {
                    continue;
                }

                $derivedFact = [
                    'id' => $rule['conclusion_symptom_id'],
                    'code' => $rule['conclusion_code'],
                    'label' => $rule['conclusion_label'],
                    'cf_user' => $derivedCf,
                ];
                $factsBySymptomId[$rule['conclusion_symptom_id']] = $derivedFact;
                $derivedFactsBySymptomId[$rule['conclusion_symptom_id']] = $derivedFact;
                $processStepsByRuleId[$rule['id']] = [
                    'from' => implode(
                        $rule['condition_operator'] === 'or' ? ' atau ' : ' dan ',
                        array_column($premiseFacts, 'label'),
                    ),
                    'to' => $rule['conclusion_label'],
                ];
                $factUpdated = true;
            }

            if (! $factUpdated) {
                break;
            }
        }

        return [
            'format' => 'forward_chaining_trace_v3',
            'status' => $derivedFactsBySymptomId === [] ? 'no_new_facts' : 'completed',
            'initial_facts' => array_values($initialFacts),
            'new_facts' => array_values($derivedFactsBySymptomId),
            'process_steps' => array_values($processStepsByRuleId),
        ];
    }
}
