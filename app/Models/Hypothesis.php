<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hypothesis extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
        'is_note',
        'processor_tier',
        'processor_spec',
        'ram_gb',
        'ram_spec',
        'storage_gb',
        'storage_spec',
        'gpu_tier',
        'gpu_spec',
    ];

    protected function casts(): array
    {
        return [
            'is_note' => 'boolean',
            'processor_tier' => 'integer',
            'ram_gb' => 'integer',
            'storage_gb' => 'integer',
            'gpu_tier' => 'integer',
        ];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class);
    }

    public function consultationResults(): HasMany
    {
        return $this->hasMany(ConsultationResult::class);
    }
}
