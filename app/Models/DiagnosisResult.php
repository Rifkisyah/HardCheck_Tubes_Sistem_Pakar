<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['diagnosis_session_id', 'damage_hypothesis_id', 'damage_snapshot', 'cf_final', 'rank', 'result_status'])]
class DiagnosisResult extends Model
{
    protected function casts(): array
    {
        return [
            'cf_final' => 'decimal:10',
            'rank' => 'integer',
        ];
    }

    public function diagnosisSession(): BelongsTo
    {
        return $this->belongsTo(DiagnosisSession::class);
    }

    public function damageHypothesis(): BelongsTo
    {
        return $this->belongsTo(DamageHypothesis::class);
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(DiagnosisEvidence::class);
    }

    public function solutionSnapshots(): HasMany
    {
        return $this->hasMany(DiagnosisResultSolution::class);
    }
}
