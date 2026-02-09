<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabinet extends Model
{
    protected $fillable = [
        'period_id',
        'name',
        'tagline',
        'logo',
        'vision',
        'mission',
        'description',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class)->orderBy('order');
    }
}
