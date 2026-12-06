<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnosis_evidence', function (Blueprint $table): void {
            $table->longText('step_status')->change();
        });
    }

    public function down(): void
    {
        DB::table('diagnosis_evidence')->update([
            'step_status' => DB::raw(<<<'SQL'
                CASE
                    WHEN step_status = 'conflict' THEN 'conflict'
                    WHEN step_status = 'zero_identity' THEN 'zero_identity'
                    WHEN step_status LIKE 'positive:%' THEN 'positive'
                    WHEN step_status LIKE 'negative:%' THEN 'negative'
                    WHEN step_status LIKE 'mixed:%' THEN 'mixed'
                    ELSE LEFT(step_status, 24)
                END
            SQL),
        ]);

        Schema::table('diagnosis_evidence', function (Blueprint $table): void {
            $table->string('step_status', 24)->default('combined')->change();
        });
    }
};
