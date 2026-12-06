<?php

namespace Database\Seeders;

use App\Models\AnswerScaleOption;
use App\Models\DamageHypothesis;
use App\Models\HardwareComponent;
use App\Models\KnowledgeBaseVersion;
use App\Models\KnowledgeRule;
use App\Models\KnowledgeSource;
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
            $source = KnowledgeSource::query()->firstOrCreate(
                ['identifier' => $data['source']['identifier']],
                $data['source'],
            );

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
                        'scope' => 'hardware',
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

            $version = KnowledgeBaseVersion::query()->firstOrCreate(
                ['version' => 'cf-kalyzta-2023-v1'],
                [
                    'status' => 'draft',
                    'notes' => 'Import data CF hardware terverifikasi. Periksa draft dan solusi keselamatan sebelum publish.',
                ],
            );

            foreach ($this->answerScale() as $index => $option) {
                AnswerScaleOption::query()->firstOrCreate(
                    ['knowledge_base_version_id' => $version->id, 'label' => $option['label']],
                    [
                        'cf_user' => $option['cf_user'],
                        'sort_order' => $index + 1,
                        'is_unknown' => $option['is_unknown'],
                    ],
                );
            }

            foreach ($data['rules'] as $row) {
                $damage = $damages[$row['damage_code']] ?? null;
                $symptom = $symptoms[$row['symptom_code']] ?? null;
                if ($damage === null || $symptom === null) {
                    continue;
                }

                KnowledgeRule::query()->firstOrCreate(
                    [
                        'knowledge_base_version_id' => $version->id,
                        'damage_hypothesis_id' => $damage->id,
                        'symptom_id' => $symptom->id,
                    ],
                    [
                        'knowledge_source_id' => $source->id,
                        'source_locator' => $row['source_locator'],
                        'mb' => $row['mb'],
                        'md' => $row['md'],
                        'cf_expert' => $row['cf_expert'],
                        'is_active' => true,
                    ],
                );
            }
        });
    }

    /** @return list<array{label: string, cf_user: float, is_unknown: bool}> */
    private function answerScale(): array
    {
        return [
            ['label' => 'Pasti Tidak', 'cf_user' => -1.0, 'is_unknown' => false],
            ['label' => 'Hampir Pasti Tidak', 'cf_user' => -0.8, 'is_unknown' => false],
            ['label' => 'Kemungkinan Besar Tidak', 'cf_user' => -0.6, 'is_unknown' => false],
            ['label' => 'Mungkin Tidak', 'cf_user' => -0.4, 'is_unknown' => false],
            ['label' => 'Tidak Tahu / Tidak Yakin', 'cf_user' => 0.0, 'is_unknown' => true],
            ['label' => 'Mungkin', 'cf_user' => 0.4, 'is_unknown' => false],
            ['label' => 'Kemungkinan Besar', 'cf_user' => 0.6, 'is_unknown' => false],
            ['label' => 'Hampir Pasti', 'cf_user' => 0.8, 'is_unknown' => false],
            ['label' => 'Pasti', 'cf_user' => 1.0, 'is_unknown' => false],
        ];
    }
}
