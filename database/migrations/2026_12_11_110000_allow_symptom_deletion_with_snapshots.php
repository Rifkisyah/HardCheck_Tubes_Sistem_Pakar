<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnosis_answers', function (Blueprint $table): void {
            $table->dropForeign('diagnosis_answers_symptom_id_foreign');
            $table->unsignedBigInteger('symptom_id')->nullable()->change();
            $table->foreign('symptom_id', 'diagnosis_answers_symptom_id_foreign')
                ->references('id')
                ->on('symptoms')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('diagnosis_answers')->whereNull('symptom_id')->exists()) {
            throw new RuntimeException('Cannot restore the required symptom reference after a symptom was deleted.');
        }

        Schema::table('diagnosis_answers', function (Blueprint $table): void {
            $table->dropForeign('diagnosis_answers_symptom_id_foreign');
            $table->unsignedBigInteger('symptom_id')->nullable(false)->change();
            $table->foreign('symptom_id', 'diagnosis_answers_symptom_id_foreign')
                ->references('id')
                ->on('symptoms')
                ->restrictOnDelete();
        });
    }
};
