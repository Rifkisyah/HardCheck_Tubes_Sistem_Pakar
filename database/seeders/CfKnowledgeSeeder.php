<?php

namespace Database\Seeders;

use App\Models\DamageHypothesis;
use App\Models\DamageSymptomRule;
use App\Models\HardwareComponent;
use App\Models\Symptom;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CfKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(__DIR__.'/data/cf_knowledge.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        DB::transaction(function () use ($data): void {
            $components = [];
            foreach ($data['components'] as $row) {
                $components[$row['Kode']] = HardwareComponent::query()->firstOrCreate(
                    ['code' => $row['Kode']],
                    ['name' => $row['Komponen'], 'description' => null, 'is_active' => true],
                );
            }

            $damages = [];
            foreach ($data['damages'] as $row) {
                $component = $components[$row['component_code']] ?? null;
                if ($component === null) {
                    continue;
                }

                $damages[$row['code']] = DamageHypothesis::query()->firstOrCreate(
                    ['code' => $row['code']],
                    [
                        'hardware_component_id' => $component->id,
                        'name' => $row['name'],
                        'description' => $row['description'],
                        'is_active' => true,
                    ],
                );
            }

            $symptoms = [];
            foreach ($data['symptoms'] as $row) {
                $symptoms[$row['code']] = Symptom::query()->firstOrCreate(
                    ['code' => $row['code']],
                    ['question' => $row['question'], 'explanation' => null, 'is_active' => true],
                );
            }

            foreach ($data['rules'] as $row) {
                $damage = $damages[$row['damage_code']] ?? null;
                $symptom = $symptoms[$row['symptom_code']] ?? null;
                if ($damage === null || $symptom === null) {
                    continue;
                }

                DamageSymptomRule::query()->firstOrCreate(
                    [
                        'damage_hypothesis_id' => $damage->id,
                        'symptom_id' => $symptom->id,
                    ],
                    [
                        'cf_expert' => $row['cf_expert'],
                        'is_active' => true,
                    ],
                );
            }
        });
    }
}
