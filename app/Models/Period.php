<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Period extends Model
{
    protected $fillable = [
        'name',
        'year_start',
        'year_end',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function cabinets(): HasMany
    {
        return $this->hasMany(Cabinet::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
