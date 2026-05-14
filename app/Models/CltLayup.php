<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CltLayup extends Model
{
    /** @use HasFactory<\Database\Factories\CltLayupFactory> */
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'code',
        'name',
        'description',
        'thickness',
        'ply_count',
        'species_grade',
        'revision',
        'status',
    ];

    protected $appends = [
        'total_thickness',
        'computed_ply_count',
    ];

    protected function casts(): array
    {
        return [
            'thickness' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function layers(): HasMany
    {
        return $this->hasMany(CltLayer::class, 'layup_id')->orderBy('layer_order');
    }

    public function getTotalThicknessAttribute(): float
    {
        if (! $this->relationLoaded('layers')) {
            return (float) $this->layers()->sum('thickness');
        }

        return (float) $this->layers->sum('thickness');
    }

    public function getComputedPlyCountAttribute(): int
    {
        if (! $this->relationLoaded('layers')) {
            return $this->layers()->count();
        }

        return $this->layers->count();
    }
}
