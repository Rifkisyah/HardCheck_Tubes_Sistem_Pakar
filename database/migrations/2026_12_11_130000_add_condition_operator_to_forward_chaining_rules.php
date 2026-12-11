<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forward_chaining_rules', function (Blueprint $table): void {
            $table->string('condition_operator', 3)->default('and')->after('conclusion_symptom_id');
        });

        foreach (DB::table('forward_chaining_rules')->orderBy('id')->get() as $rule) {
            $conditionSymptomIds = DB::table('forward_chaining_rule_conditions')
                ->where('forward_chaining_rule_id', $rule->id)
                ->orderBy('symptom_id')
                ->pluck('symptom_id')
                ->implode(',');

            DB::table('forward_chaining_rules')
                ->where('id', $rule->id)
                ->update([
                    'signature' => hash('sha256', $rule->conclusion_symptom_id.':and:'.$conditionSymptomIds),
                ]);
        }
    }

    public function down(): void
    {
        foreach (DB::table('forward_chaining_rules')->orderBy('id')->get() as $rule) {
            $conditionSymptomIds = DB::table('forward_chaining_rule_conditions')
                ->where('forward_chaining_rule_id', $rule->id)
                ->orderBy('symptom_id')
                ->pluck('symptom_id')
                ->implode(',');

            DB::table('forward_chaining_rules')
                ->where('id', $rule->id)
                ->update([
                    'signature' => hash('sha256', $rule->conclusion_symptom_id.':'.$conditionSymptomIds),
                ]);
        }

        Schema::table('forward_chaining_rules', function (Blueprint $table): void {
            $table->dropColumn('condition_operator');
        });
    }
};
