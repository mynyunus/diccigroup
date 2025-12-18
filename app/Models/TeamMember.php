<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class TeamMember extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'position',
        'description',
        'image',
        'initials',
        'gradient_color',
        'order',
        'is_active',
        'name_translations',
        'position_translations',
        'description_translations',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'name_translations' => 'array',
        'position_translations' => 'array',
        'description_translations' => 'array',
    ];

    /**
     * Define translatable attributes
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return ['name', 'position', 'description'];
    }
}
