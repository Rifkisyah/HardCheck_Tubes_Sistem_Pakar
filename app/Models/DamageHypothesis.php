<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'hardware_component_id', 'name', 'description', 'scope', 'is_active'])]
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

    public function knowledgeRules(): HasMany
    {
        return $this->hasMany(KnowledgeRule::class);
    }

    public function solutions(): HasMany
    {
        return $this->hasMany(Solution::class);
    }
}
