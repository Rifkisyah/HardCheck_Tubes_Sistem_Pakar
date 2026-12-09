<?php

namespace App\Services;

final class ForwardChainingEngine
{
    /**
     * @param list<array{code: string, label: string}> $selectedSymptoms
     * @param list<array{symptom_code: string, symptom_label: string, damage_code: string, damage_label: string, cf_expert: float, source: string}> $rules
     * @param list<array{code: string, label: string, cf_final: float, status: string}> $conclusions
     * @return array<string, mixed>
     */
    public function derive(array $selectedSymptoms, array $rules, array $conclusions): array
    {
        $facts = [];

        foreach ($selectedSymptoms as $symptom) {
            $facts[] = [
                'code' => $symptom['code'],
                'label' => $symptom['label'],
                'kind' => 'initial',
                'origin' => 'Dipilih pengguna',
            ];
        }

        foreach ($conclusions as $conclusion) {
            $facts[] = [
                'code' => $conclusion['code'],
                'label' => $conclusion['label'],
                'kind' => 'derived',
                'origin' => 'Dihasilkan dari gejala terpilih melalui aturan basis pengetahuan',
                'cf_final' => $conclusion['cf_final'],
                'status' => $conclusion['status'],
            ];
        }

        $positiveConclusionCodes = collect($conclusions)
            ->filter(fn (array $conclusion): bool => $conclusion['status'] === 'combined' && $conclusion['cf_final'] > 0.0)
            ->pluck('code')
            ->all();
        $processSteps = [];
        $trace = [];

        foreach ($rules as $index => $rule) {
            $trace[] = [
                'rule' => 'FC-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'fact_code' => $rule['symptom_code'],
                'fact_label' => $rule['symptom_label'],
                'conclusion' => $rule['damage_code'],
                'damage_label' => $rule['damage_label'],
                'cf_expert' => $rule['cf_expert'],
                'source' => $rule['source'],
            ];

            if (in_array($rule['damage_code'], $positiveConclusionCodes, true)) {
                $processSteps[] = [
                    'from' => $rule['symptom_label'],
                    'to' => $rule['damage_label'],
                ];
            }
        }

        return [
            'format' => 'symptom_rule_trace_v2',
            'status' => $positiveConclusionCodes === [] ? 'insufficient_information' : 'completed',
            'facts' => $facts,
            'new_facts' => collect($conclusions)
                ->filter(fn (array $conclusion): bool => $conclusion['status'] === 'combined' && $conclusion['cf_final'] > 0.0)
                ->map(fn (array $conclusion): array => [
                    'code' => $conclusion['code'],
                    'label' => $conclusion['label'],
                ])
                ->values()
                ->all(),
            'process_steps' => $processSteps,
            'trace' => $trace,
            'source_snapshot' => 'Juan Kalyzta dan Mohammad Syafrullah (2023), SKANIKA 6(1), Tabel 3, hlm. 15–16.',
            'inference_scope' => 'Aturan sumber yang tersedia menghubungkan satu gejala dengan satu dugaan kerusakan. Tidak ada fakta perantara atau aturan gabungan yang ditambahkan tanpa sumber tervalidasi.',
        ];
    }
}
