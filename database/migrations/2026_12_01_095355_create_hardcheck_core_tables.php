<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // A failed MySQL DDL statement can leave earlier tables in place even
        // though Laravel does not record this migration as complete. Reuse
        // those tables so this migration can safely resume on the next run.
        $createIfMissing = static function (string $name, callable $definition): void {
            if (! Schema::hasTable($name)) {
                Schema::create($name, $definition);
            }
        };

        $createIfMissing('hardware_components', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        $createIfMissing('damage_hypotheses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('hardware_component_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 160);
            $table->text('description')->nullable();
            $table->string('scope', 24)->default('hardware')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        $createIfMissing('symptoms', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('question', 255);
            $table->text('explanation')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        $createIfMissing('knowledge_sources', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('authors')->nullable();
            $table->string('publication', 255)->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->string('source_table', 80)->nullable();
            $table->string('source_pages', 80)->nullable();
            $table->string('identifier', 255)->nullable();
            $table->text('url')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        $createIfMissing('knowledge_base_versions', function (Blueprint $table) {
            $table->id();
            $table->string('version', 40)->unique();
            $table->string('status', 20)->default('draft')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        $createIfMissing('solutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_base_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('damage_hypothesis_id')->constrained()->restrictOnDelete();
            $table->foreignId('knowledge_source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->text('instructions');
            $table->string('safety_level', 24)->default('review_required')->index();
            $table->string('review_status', 24)->default('pending')->index();
            $table->boolean('is_active')->default(false)->index();
            $table->timestamps();
        });

        $createIfMissing('knowledge_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_base_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('damage_hypothesis_id')->constrained()->restrictOnDelete();
            $table->foreignId('symptom_id')->constrained()->restrictOnDelete();
            $table->foreignId('knowledge_source_id')->constrained()->restrictOnDelete();
            $table->string('source_locator', 120)->nullable();
            $table->decimal('mb', 6, 5);
            $table->decimal('md', 6, 5);
            $table->decimal('cf_expert', 7, 5);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(
                ['knowledge_base_version_id', 'damage_hypothesis_id', 'symptom_id'],
                'knowledge_rules_version_damage_symptom_unique'
            );
            $table->index(
                ['knowledge_base_version_id', 'symptom_id', 'is_active'],
                'knowledge_rules_version_symptom_active_index'
            );
        });

        if (Schema::hasTable('knowledge_rules') && ! Schema::hasIndex('knowledge_rules', 'knowledge_rules_version_symptom_active_index')) {
            Schema::table('knowledge_rules', function (Blueprint $table) {
                $table->index(
                    ['knowledge_base_version_id', 'symptom_id', 'is_active'],
                    'knowledge_rules_version_symptom_active_index'
                );
            });
        }

        $createIfMissing('answer_scale_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_base_version_id')->constrained()->restrictOnDelete();
            $table->string('label', 80);
            $table->decimal('cf_user', 3, 1);
            $table->unsignedSmallInteger('sort_order');
            $table->boolean('is_unknown')->default(false);
            $table->timestamps();
            $table->unique(['knowledge_base_version_id', 'label'], 'answer_scale_version_label_unique');
            $table->unique(['knowledge_base_version_id', 'sort_order'], 'answer_scale_version_order_unique');
        });

        $createIfMissing('diagnosis_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('knowledge_base_version_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('in_progress')->index();
            $table->string('outcome_status', 30)->nullable();
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        $createIfMissing('diagnosis_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('symptom_id')->constrained()->restrictOnDelete();
            $table->string('label_snapshot', 80);
            $table->decimal('cf_user', 3, 1);
            $table->string('question_snapshot', 255);
            $table->timestamps();
            $table->unique(['diagnosis_session_id', 'symptom_id'], 'diagnosis_answers_session_symptom_unique');
        });

        $createIfMissing('diagnosis_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('damage_hypothesis_id')->nullable()->constrained()->nullOnDelete();
            $table->string('damage_snapshot', 160)->nullable();
            $table->decimal('cf_final', 12, 10)->nullable();
            $table->unsignedSmallInteger('rank')->nullable();
            $table->string('result_status', 24);
            $table->timestamps();
            $table->unique(
                ['diagnosis_session_id', 'damage_hypothesis_id'],
                'diagnosis_results_session_damage_unique'
            );
            $table->index(['diagnosis_session_id', 'rank']);
        });

        $createIfMissing('diagnosis_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('symptom_id')->nullable()->constrained()->nullOnDelete();
            $table->string('symptom_snapshot', 255);
            $table->decimal('cf_user', 3, 1);
            $table->decimal('mb', 6, 5);
            $table->decimal('md', 6, 5);
            $table->decimal('cf_expert', 7, 5);
            $table->decimal('cf_evidence', 12, 10);
            $table->unsignedSmallInteger('step_order');
            $table->decimal('combined_before', 12, 10)->nullable();
            $table->decimal('combined_after', 12, 10)->nullable();
            $table->longText('step_status');
            $table->string('source_snapshot', 255);
            $table->timestamps();
            $table->unique(['diagnosis_result_id', 'step_order'], 'diagnosis_evidence_result_order_unique');
        });

        $createIfMissing('diagnosis_result_solutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('diagnosis_result_id')->constrained()->cascadeOnDelete();
            $table->foreignId('solution_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title_snapshot', 160);
            $table->text('instructions_snapshot');
            $table->string('safety_snapshot', 24);
            $table->timestamps();
        });

        $createIfMissing('knowledge_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('entity_type', 80);
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('before_json')->nullable();
            $table->json('after_json')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['entity_type', 'entity_id', 'created_at'], 'knowledge_audit_entity_created_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_audit_logs');
        Schema::dropIfExists('diagnosis_result_solutions');
        Schema::dropIfExists('diagnosis_evidence');
        Schema::dropIfExists('diagnosis_results');
        Schema::dropIfExists('diagnosis_answers');
        Schema::dropIfExists('diagnosis_sessions');
        Schema::dropIfExists('answer_scale_options');
        Schema::dropIfExists('knowledge_rules');
        Schema::dropIfExists('solutions');
        Schema::dropIfExists('knowledge_base_versions');
        Schema::dropIfExists('knowledge_sources');
        Schema::dropIfExists('symptoms');
        Schema::dropIfExists('damage_hypotheses');
        Schema::dropIfExists('hardware_components');
    }
};
