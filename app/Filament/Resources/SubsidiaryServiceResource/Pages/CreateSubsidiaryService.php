<?php

namespace App\Filament\Resources\SubsidiaryServiceResource\Pages;

use App\Filament\Resources\SubsidiaryServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSubsidiaryService extends CreateRecord
{
    protected static string $resource = SubsidiaryServiceResource::class;

    public ?string $maxContentWidth = 'full';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle main subsidiary translations
        foreach (['name', 'description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Handle hero section translations
        foreach (['hero_subtitle', 'hero_title', 'hero_description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Handle role focus translations
        foreach (['role_focus_title', 'role_focus_description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform role_focus_items from repeater format to array of strings
        $roleFocusItemsMs = [];
        if (isset($data['role_focus_items']) && is_array($data['role_focus_items'])) {
            $roleFocusItemsMs = array_map(function ($item) {
                return is_array($item) && isset($item['item']) ? $item['item'] : $item;
            }, $data['role_focus_items']);
        }
        $roleFocusItemsEn = [];
        if (isset($data['role_focus_items_en']) && is_array($data['role_focus_items_en'])) {
            $roleFocusItemsEn = array_map(function ($item) {
                return is_array($item) && isset($item['item']) ? $item['item'] : $item;
            }, $data['role_focus_items_en']);
        }
        $data['role_focus_items_translations'] = json_encode([
            'ms' => $roleFocusItemsMs,
            'en' => $roleFocusItemsEn,
        ]);
        unset($data['role_focus_items'], $data['role_focus_items_en']);

        // Handle company summary translations
        foreach (['company_summary_title', 'company_summary_footer'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform company_summary_items from repeater format to array of objects
        $companySummaryItemsMs = $data['company_summary_items'] ?? [];
        $companySummaryItemsEn = $data['company_summary_items_en'] ?? [];
        $data['company_summary_items_translations'] = json_encode([
            'ms' => $companySummaryItemsMs,
            'en' => $companySummaryItemsEn,
        ]);
        unset($data['company_summary_items'], $data['company_summary_items_en']);

        // Handle org chart translations
        $data['org_chart_title_translations'] = json_encode([
            'ms' => $data['org_chart_title'] ?? null,
            'en' => $data['org_chart_title_en'] ?? null,
        ]);
        unset($data['org_chart_title_en']);

        // Transform org_chart_items from repeater format to array of objects
        $orgChartItemsMs = $data['org_chart_items'] ?? [];
        $orgChartItemsEn = $data['org_chart_items_en'] ?? [];
        $data['org_chart_items_translations'] = json_encode([
            'ms' => $orgChartItemsMs,
            'en' => $orgChartItemsEn,
        ]);
        unset($data['org_chart_items'], $data['org_chart_items_en']);

        // Handle CTA translations
        foreach (['cta_title', 'cta_description', 'cta_button_text'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        return $data;
    }
}
