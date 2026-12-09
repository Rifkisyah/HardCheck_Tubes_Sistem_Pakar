<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('diagnosis_sessions', function (Blueprint $table): void {
            $table->json('forward_chaining_trace')->nullable()->after('outcome_status');
        });
    }

    public function down(): void
    {
        Schema::table('diagnosis_sessions', function (Blueprint $table): void {
            $table->dropColumn('forward_chaining_trace');
        });
    }
};
