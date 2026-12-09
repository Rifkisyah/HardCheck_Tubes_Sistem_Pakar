<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'knowledge_base_version_id', 'status', 'outcome_status', 'forward_chaining_trace', 'started_at', 'submitted_at'])]
class DiagnosisSession extends Model
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'submitted_at' => 'datetime',
            'forward_chaining_trace' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(KnowledgeBaseVersion::class, 'knowledge_base_version_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(DiagnosisAnswer::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(DiagnosisResult::class);
    }
}
