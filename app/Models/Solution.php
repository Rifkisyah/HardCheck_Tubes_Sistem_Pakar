<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['knowledge_base_version_id', 'damage_hypothesis_id', 'knowledge_source_id', 'title', 'instructions', 'safety_level', 'review_status', 'is_active'])]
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

    public function version(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBaseVersion::class, 'knowledge_base_version_id');
    }

    public function knowledgeSource(): BelongsTo
    {
        return $this->belongsTo(KnowledgeSource::class);
    }
}
