<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    /** @use HasFactory<\Database\Factories\SupplierFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'primary_contact',
        'location',
        'material_certifications',
        'last_audit_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'last_audit_date' => 'date',
        ];
    }

    public function layups(): HasMany
    {
        return $this->hasMany(CltLayup::class);
    }
}
