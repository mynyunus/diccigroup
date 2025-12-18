<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class Product extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'intro',
        'features',
        'image',
        'route_name',
        'order',
        'is_active',
        'name_translations',
        'description_translations',
        'features_translations',
        // Sales page fields
        'hero_title',
        'hero_description',
        'benefits',
        'usage_title',
        'usage_instructions',
        'purchase_title',
        'purchase_description',
        'website_url',
        'tiktok_url',
        'shopee_url',
        // Sales page translations
        'hero_title_translations',
        'hero_description_translations',
        'benefits_translations',
        'usage_title_translations',
        'usage_instructions_translations',
        'purchase_title_translations',
        'purchase_description_translations',
    ];

    protected $casts = [
        'features' => 'array',
        'benefits' => 'array',
        'usage_instructions' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
        'name_translations' => 'array',
        'description_translations' => 'array',
        'features_translations' => 'array',
        'hero_title_translations' => 'array',
        'hero_description_translations' => 'array',
        'benefits_translations' => 'array',
        'usage_title_translations' => 'array',
        'usage_instructions_translations' => 'array',
        'purchase_title_translations' => 'array',
        'purchase_description_translations' => 'array',
    ];

    /**
     * Define translatable attributes
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return [
            'name', 
            'description', 
            'features',
            'hero_title',
            'hero_description',
            'benefits',
            'usage_title',
            'usage_instructions',
            'purchase_title',
            'purchase_description',
        ];
    }
}
