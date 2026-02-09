<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'description',
        'address',
        'email',
        'phone',
        'social_media',
    ];

    protected $casts = [
        'social_media' => 'array',
    ];
}
