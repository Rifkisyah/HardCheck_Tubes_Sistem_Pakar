<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['knowledge_base_version_id', 'label', 'cf_user', 'sort_order', 'is_unknown'])]
class AnswerScaleOption extends Model
{
    protected function casts(): array
    {
        return [
            'cf_user' => 'decimal:1',
            'sort_order' => 'integer',
            'is_unknown' => 'boolean',
        ];
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBaseVersion::class, 'knowledge_base_version_id');
    }
}
