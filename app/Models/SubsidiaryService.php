<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubsidiaryService extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'icon_color',
        'route_name',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
}
