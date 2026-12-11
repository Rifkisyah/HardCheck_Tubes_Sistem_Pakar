<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['diagnosis_result_id', 'symptom_id', 'symptom_snapshot', 'cf_user', 'mb', 'md', 'cf_expert', 'cf_evidence', 'step_order', 'combined_before', 'combined_after', 'step_status', 'is_inferred'])]
class DiagnosisEvidence extends Model
{
    protected function casts(): array
    {
        return [
            'cf_user' => 'decimal:1',
            'mb' => 'decimal:5',
            'md' => 'decimal:5',
            'cf_expert' => 'decimal:5',
            'cf_evidence' => 'decimal:10',
            'combined_before' => 'decimal:10',
            'combined_after' => 'decimal:10',
            'step_order' => 'integer',
            'is_inferred' => 'boolean',
        ];
    }

    public function diagnosisResult(): BelongsTo
    {
        return $this->belongsTo(DiagnosisResult::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
