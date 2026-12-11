<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['conclusion_symptom_id', 'condition_operator', 'cf_expert', 'signature', 'is_active'])]
class ForwardChainingRule extends Model
{
    protected function casts(): array
    {
        return [
            'cf_expert' => 'decimal:5',
            'is_active' => 'boolean',
        ];
    }

    public function conclusionSymptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class, 'conclusion_symptom_id');
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(ForwardChainingRuleCondition::class);
    }
}
