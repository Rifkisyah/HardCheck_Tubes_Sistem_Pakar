<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['diagnosis_session_id', 'symptom_id', 'label_snapshot', 'cf_user', 'question_snapshot'])]
class DiagnosisAnswer extends Model
{
    protected function casts(): array
    {
        return ['cf_user' => 'decimal:1'];
    }

    public function diagnosisSession(): BelongsTo
    {
        return $this->belongsTo(DiagnosisSession::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
