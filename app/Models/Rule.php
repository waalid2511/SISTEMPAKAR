<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rule extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'hypothesis_id',
        'description',
        'needs_expert_validation',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'needs_expert_validation' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function hypothesis(): BelongsTo
    {
        return $this->belongsTo(Hypothesis::class);
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class);
    }

    /**
     * Format ekspresi logika IF-THEN untuk tampilan alur penalaran dan admin.
     */
    public function getExpressionAttribute(): string
    {
        $parts = $this->conditions->map(function (RuleCondition $cond) {
            $code = $cond->fact?->code ?? '?';
            return $cond->is_negated ? "NOT {$code}" : $code;
        });

        $antecedent = $parts->isNotEmpty() ? $parts->implode(' AND ') : '-';
        $consequent = $this->hypothesis?->code ?? '?';

        return "IF {$antecedent} THEN {$consequent}";
    }
}
