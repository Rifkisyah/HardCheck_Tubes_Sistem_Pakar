<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['forward_chaining_rule_id', 'symptom_id'])]
class ForwardChainingRuleCondition extends Model
{
    public function rule(): BelongsTo
    {
        return $this->belongsTo(ForwardChainingRule::class, 'forward_chaining_rule_id');
    }

    public function symptom(): BelongsTo
    {
        return $this->belongsTo(Symptom::class);
    }
}
