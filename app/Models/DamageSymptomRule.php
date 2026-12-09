<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['damage_hypothesis_id', 'symptom_id', 'cf_expert', 'is_active'])]
class DamageSymptomRule extends Model
{
    protected function casts(): array
    {
        return [
            'cf_expert' => 'decimal:5',
            'is_active' => 'boolean',
        ];
    }

    public function damageHypothesis(): BelongsTo
    {
        return $this->belongsTo(DamageHypothesis::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
