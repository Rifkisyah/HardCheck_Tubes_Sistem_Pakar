<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['damage_hypothesis_id', 'title', 'instructions', 'review_notes', 'safety_level', 'review_status', 'is_active'])]
class Solution extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function damageHypothesis(): BelongsTo
    {
        return $this->belongsTo(DamageHypothesis::class);
    }

}
