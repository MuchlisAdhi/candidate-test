<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CltLayer extends Model
{
    /** @use HasFactory<\Database\Factories\CltLayerFactory> */
    use HasFactory;

    protected $fillable = [
        'layup_id',
        'layer_order',
        'thickness',
        'width',
        'angle',
        'grade',
        'species',
    ];

    protected function casts(): array
    {
        return [
            'thickness' => 'decimal:2',
            'width' => 'decimal:2',
        ];
    }

    public function layup(): BelongsTo
    {
        return $this->belongsTo(CltLayup::class, 'layup_id');
    }
}
