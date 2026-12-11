<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['code', 'question', 'explanation', 'is_active'])]
class Symptom extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function damageSymptomRules(): HasMany
    {
        return $this->hasMany(DamageSymptomRule::class);
    }

    public function damageHypotheses(): BelongsToMany
    {
        return $this->belongsToMany(DamageHypothesis::class, 'damage_symptom_rules')
            ->withPivot(['cf_expert', 'is_active'])
            ->withTimestamps();
    }

    public function forwardChainingConditions(): HasMany
    {
        return $this->hasMany(ForwardChainingRuleCondition::class);
    }

    public function forwardChainingConclusions(): HasMany
    {
        return $this->hasMany(ForwardChainingRule::class, 'conclusion_symptom_id');
    }
}
