<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class News extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'published_at',
        'status',
        'title_translations',
        'excerpt_translations',
        'content_translations',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'title_translations' => 'array',
        'excerpt_translations' => 'array',
        'content_translations' => 'array',
    ];

    /**
     * Define translatable attributes
     *
     * @return array
     */
    protected function getTranslatableAttributes(): array
    {
        return ['title', 'excerpt', 'content'];
    }
}
