<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['knowledge_base_version_id', 'damage_hypothesis_id', 'symptom_id', 'knowledge_source_id', 'source_locator', 'mb', 'md', 'cf_expert', 'is_active'])]
class KnowledgeRule extends Model
{
    protected function casts(): array
    {
        return [
            'mb' => 'decimal:5',
            'md' => 'decimal:5',
            'cf_expert' => 'decimal:5',
            'is_active' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBaseVersion::class, 'knowledge_base_version_id');
    }

    public function damageHypothesis(): BelongsTo
    {
        return $this->belongsTo(DamageHypothesis::class);
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }

    public function knowledgeSource(): BelongsTo
    {
        return $this->belongsTo(KnowledgeSource::class);
    }
}
