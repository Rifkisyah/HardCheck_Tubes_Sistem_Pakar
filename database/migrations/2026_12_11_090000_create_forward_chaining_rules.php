<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forward_chaining_rules', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('conclusion_symptom_id');
            $table->decimal('cf_expert', 7, 5);
            $table->char('signature', 64)->unique('forward_chaining_rules_signature_unique');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->foreign('conclusion_symptom_id', 'fcr_conclusion_symptom_fk')
                ->references('id')
                ->on('symptoms')
                ->restrictOnDelete();
        });

        Schema::create('forward_chaining_rule_conditions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('forward_chaining_rule_id');
            $table->unsignedBigInteger('symptom_id');
            $table->timestamps();
            $table->unique(
                ['forward_chaining_rule_id', 'symptom_id'],
                'forward_chain_rule_symptom_unique',
            );
            $table->foreign('forward_chaining_rule_id', 'fcrc_rule_fk')
                ->references('id')
                ->on('forward_chaining_rules')
                ->cascadeOnDelete();
            $table->foreign('symptom_id', 'fcrc_symptom_fk')
                ->references('id')
                ->on('symptoms')
                ->restrictOnDelete();
        });

        Schema::table('diagnosis_evidence', function (Blueprint $table): void {
            if (! Schema::hasColumn('diagnosis_evidence', 'is_inferred')) {
                $table->boolean('is_inferred')->default(false)->after('step_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('diagnosis_evidence', function (Blueprint $table): void {
            $table->dropColumn('is_inferred');
        });

        Schema::dropIfExists('forward_chaining_rule_conditions');
        Schema::dropIfExists('forward_chaining_rules');
    }
};
