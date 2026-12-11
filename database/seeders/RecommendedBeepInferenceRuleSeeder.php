<?php

namespace Database\Seeders;

use App\Models\ForwardChainingRule;
use App\Models\Symptom;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RecommendedBeepInferenceRuleSeeder extends Seeder
{
    public function run(): void
    {
        $symptomsByCode = Symptom::query()
            ->whereIn('code', ['G05', 'G25', 'G28'])
            ->get()
            ->keyBy('code');

        if ($symptomsByCode->count() !== 3) {
            throw new RuntimeException('Gejala G05, G25, dan G28 harus tersedia sebelum aturan beep dibuat.');
        }

        $conditionSymptomIds = collect([
            (int) $symptomsByCode['G25']->id,
            (int) $symptomsByCode['G28']->id,
        ])->sort()->values()->all();
        $conclusionSymptomId = (int) $symptomsByCode['G05']->id;
        $signature = hash('sha256', $conclusionSymptomId.':or:'.implode(',', $conditionSymptomIds));

        DB::transaction(function () use ($conditionSymptomIds, $conclusionSymptomId, $signature): void {
            $rule = ForwardChainingRule::query()->firstOrCreate(
                ['signature' => $signature],
                [
                    'conclusion_symptom_id' => $conclusionSymptomId,
                    'condition_operator' => 'or',
                    'cf_expert' => '1.00000',
                    'is_active' => true,
                ],
            );

            if ($rule->wasRecentlyCreated) {
                $rule->conditions()->createMany(array_map(
                    fn (int $symptomId): array => ['symptom_id' => $symptomId],
                    $conditionSymptomIds,
                ));
            }
        });
    }
}
