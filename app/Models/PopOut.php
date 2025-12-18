<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class PopOut extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'content',
        'button_text',
        'cta_url',
        'image',
        'is_active',
        'order',
        'title_translations',
        'content_translations',
        'button_text_translations',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'title_translations' => 'array',
        'content_translations' => 'array',
        'button_text_translations' => 'array',
    ];

    /**
     * Define translatable attributes
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return ['title', 'content', 'button_text'];
    }

    /**
     * Get active pop out
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('order')
            ->first();
    }
}
