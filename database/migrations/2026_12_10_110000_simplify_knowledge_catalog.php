<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('damage_symptom_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('damage_hypothesis_id')->constrained()->restrictOnDelete();
            $table->foreignId('symptom_id')->constrained()->restrictOnDelete();
            $table->decimal('cf_expert', 7, 5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['damage_hypothesis_id', 'symptom_id'], 'damage_symptoms_pair_unique');
            $table->index(['symptom_id', 'is_active'], 'damage_symptoms_symptom_active_index');
        });

        $sourceVersionId = DB::table('knowledge_base_versions')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->value('id');

        if ($sourceVersionId === null) {
            $sourceVersionId = DB::table('knowledge_rules')->max('knowledge_base_version_id');
        }

        if ($sourceVersionId !== null) {
            $now = now();
            $rules = DB::table('knowledge_rules')
                ->where('knowledge_base_version_id', $sourceVersionId)
                ->where('is_active', true)
                ->get(['damage_hypothesis_id', 'symptom_id', 'cf_expert']);

            foreach ($rules as $rule) {
                DB::table('damage_symptom_rules')->insertOrIgnore([
                    'damage_hypothesis_id' => $rule->damage_hypothesis_id,
                    'symptom_id' => $rule->symptom_id,
                    'cf_expert' => $rule->cf_expert,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach (DB::table('diagnosis_sessions')->whereNotNull('forward_chaining_trace')->get(['id', 'forward_chaining_trace']) as $session) {
            $trace = json_decode((string) $session->forward_chaining_trace, true);

            if (! is_array($trace)) {
                continue;
            }

            unset($trace['source_snapshot']);

            foreach ($trace['trace'] ?? [] as &$step) {
                if (is_array($step)) {
                    unset($step['source']);
                }
            }
            unset($step);

            DB::table('diagnosis_sessions')
                ->where('id', $session->id)
                ->update(['forward_chaining_trace' => json_encode($trace, JSON_THROW_ON_ERROR)]);
        }

        Schema::table('diagnosis_sessions', function (Blueprint $table): void {
            $table->dropForeign(['knowledge_base_version_id']);
            $table->dropColumn('knowledge_base_version_id');
        });

        Schema::table('solutions', function (Blueprint $table): void {
            $table->dropForeign(['knowledge_base_version_id']);
            $table->dropForeign(['knowledge_source_id']);
            $table->dropColumn(['knowledge_base_version_id', 'knowledge_source_id']);
        });

        Schema::table('diagnosis_evidence', function (Blueprint $table): void {
            $table->dropColumn('source_snapshot');
        });

        Schema::table('damage_hypotheses', function (Blueprint $table): void {
            $table->dropColumn('scope');
        });

        Schema::dropIfExists('knowledge_rules');
        Schema::dropIfExists('answer_scale_options');
        Schema::dropIfExists('knowledge_audit_logs');
        Schema::dropIfExists('knowledge_sources');
        Schema::dropIfExists('knowledge_base_versions');
    }

    public function down(): void
    {
        throw new LogicException('This migration removes source, version, and audit records and cannot restore those records.');
    }
};
