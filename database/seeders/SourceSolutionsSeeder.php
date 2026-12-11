<?php

namespace Database\Seeders;

use App\Models\DamageHypothesis;
use App\Models\Solution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SourceSolutionsSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(__DIR__.'/data/source_solutions.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        DB::transaction(function () use ($data): void {
            foreach ($data['actions'] as $action) {
                $damage = DamageHypothesis::query()->where('code', $action['damage_code'])->first();

                if ($damage === null) {
                    continue;
                }

                Solution::query()->firstOrCreate(
                    [
                        'damage_hypothesis_id' => $damage->id,
                        'title' => $action['title'],
                    ],
                    [
                        'instructions' => $action['instructions'],
                        'review_notes' => $action['review_notes'],
                        'safety_level' => 'review_required',
                        'review_status' => 'pending',
                        'is_active' => false,
                    ],
                );
            }
        });
    }
}
