<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'hardware_component_id', 'name', 'description', 'is_active'])]
class DamageHypothesis extends Model
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function hardwareComponent(): BelongsTo
    {
        return $this->belongsTo(HardwareComponent::class);
    }

    public function symptomRules(): HasMany
    {
        return $this->hasMany(DamageSymptomRule::class);
    }

    public function symptoms(): BelongsToMany
    {
        return $this->belongsToMany(Symptom::class, 'damage_symptom_rules')
            ->withPivot(['cf_expert', 'is_active'])
            ->withTimestamps();
    }

    public function solutions(): HasMany
    {
        return $this->hasMany(Solution::class);
    }
}
