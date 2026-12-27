<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_code',
        'user_name',
        'has_recommendation',
        'final_processor',
        'final_ram',
        'final_storage',
        'final_gpu',
        'notes_summary',
        'triggered_rules',
    ];

    protected function casts(): array
    {
        return [
            'has_recommendation' => 'boolean',
            'notes_summary' => 'array',
            'triggered_rules' => 'array',
        ];
    }

    public function facts(): BelongsToMany
    {
        return $this->belongsToMany(Fact::class, 'consultation_facts')
            ->withTimestamps();
    }

    public function consultationFacts(): HasMany
    {
        return $this->hasMany(ConsultationFact::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ConsultationResult::class);
    }
}
