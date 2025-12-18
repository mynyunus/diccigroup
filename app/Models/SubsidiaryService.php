<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTranslations;

class SubsidiaryService extends Model
{
    use HasTranslations;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'icon_color',
        'route_name',
        'order',
        'is_active',
        'name_translations',
        'description_translations',
        // Page fields
        'hero_subtitle',
        'hero_title',
        'hero_description',
        'role_focus_title',
        'role_focus_description',
        'role_focus_items',
        'company_summary_title',
        'company_summary_items',
        'company_summary_footer',
        'org_chart_title',
        'org_chart_items',
        'cta_title',
        'cta_description',
        'cta_button_text',
        // Page translations
        'hero_subtitle_translations',
        'hero_title_translations',
        'hero_description_translations',
        'role_focus_title_translations',
        'role_focus_description_translations',
        'role_focus_items_translations',
        'company_summary_title_translations',
        'company_summary_items_translations',
        'company_summary_footer_translations',
        'org_chart_title_translations',
        'org_chart_items_translations',
        'cta_title_translations',
        'cta_description_translations',
        'cta_button_text_translations',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'name_translations' => 'array',
        'description_translations' => 'array',
        'role_focus_items' => 'array',
        'company_summary_items' => 'array',
        'org_chart_items' => 'array',
        'hero_subtitle_translations' => 'array',
        'hero_title_translations' => 'array',
        'hero_description_translations' => 'array',
        'role_focus_title_translations' => 'array',
        'role_focus_description_translations' => 'array',
        'role_focus_items_translations' => 'array',
        'company_summary_title_translations' => 'array',
        'company_summary_items_translations' => 'array',
        'company_summary_footer_translations' => 'array',
        'org_chart_title_translations' => 'array',
        'org_chart_items_translations' => 'array',
        'cta_title_translations' => 'array',
        'cta_description_translations' => 'array',
        'cta_button_text_translations' => 'array',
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
            'hero_subtitle',
            'hero_title',
            'hero_description',
            'role_focus_title',
            'role_focus_description',
            'role_focus_items',
            'company_summary_title',
            'company_summary_items',
            'company_summary_footer',
            'org_chart_title',
            'org_chart_items',
            'cta_title',
            'cta_description',
            'cta_button_text',
        ];
    }
}
