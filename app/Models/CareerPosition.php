<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class CareerPosition extends Model
{
    use HasTranslations;

    protected $fillable = [
        'key',
        'title',
        'department',
        'description',
        'responsibilities',
        'requirements',
        'image',
        'order',
        'is_active',
        'title_translations',
        'department_translations',
        'description_translations',
        'responsibilities_translations',
        'requirements_translations',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
        'title_translations' => 'array',
        'department_translations' => 'array',
        'description_translations' => 'array',
        'responsibilities_translations' => 'array',
        'requirements_translations' => 'array',
    ];

    /**
     * Define translatable attributes
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return ['title', 'department', 'description', 'responsibilities', 'requirements'];
    }
}
