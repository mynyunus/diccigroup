<?php

namespace App\Filament\Resources\SubsidiaryServiceResource\Pages;

use App\Filament\Resources\SubsidiaryServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSubsidiaryService extends EditRecord
{
    protected static string $resource = SubsidiaryServiceResource::class;

    public ?string $maxContentWidth = 'full';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Helper function to get translations (handles both array and JSON string)
        $getTranslations = function ($value) {
            if (is_array($value)) {
                return $value;
            }
            if (is_string($value)) {
                return json_decode($value, true) ?? [];
            }
            return [];
        };

        // Populate individual language fields from JSON translations for main fields
        foreach (['name', 'description'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        // Populate hero section fields
        foreach (['hero_subtitle', 'hero_title', 'hero_description'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        // Populate role focus fields
        foreach (['role_focus_title', 'role_focus_description'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        // Transform role_focus_items from ['text'] to [['item' => 'text']] for Repeater
        $roleFocusItemsTranslations = $getTranslations($data['role_focus_items_translations'] ?? []);
        $roleFocusItemsMs = $roleFocusItemsTranslations['ms'] ?? [];
        $roleFocusItemsEn = $roleFocusItemsTranslations['en'] ?? [];
        $data['role_focus_items'] = array_map(fn ($item) => ['item' => $item], $roleFocusItemsMs);
        $data['role_focus_items_en'] = array_map(fn ($item) => ['item' => $item], $roleFocusItemsEn);

        // Populate company summary fields
        foreach (['company_summary_title', 'company_summary_footer'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        // Transform company_summary_items from JSON to repeater format
        $companySummaryItemsTranslations = $getTranslations($data['company_summary_items_translations'] ?? []);
        $data['company_summary_items'] = $companySummaryItemsTranslations['ms'] ?? [];
        $data['company_summary_items_en'] = $companySummaryItemsTranslations['en'] ?? [];

        // Populate org chart title
        $orgChartTitleTranslations = $getTranslations($data['org_chart_title_translations'] ?? []);
        $data['org_chart_title'] = $orgChartTitleTranslations['ms'] ?? $data['org_chart_title'] ?? null;
        $data['org_chart_title_en'] = $orgChartTitleTranslations['en'] ?? null;

        // Transform org_chart_items from JSON to repeater format
        $orgChartItemsTranslations = $getTranslations($data['org_chart_items_translations'] ?? []);
        $data['org_chart_items'] = $orgChartItemsTranslations['ms'] ?? [];
        $data['org_chart_items_en'] = $orgChartItemsTranslations['en'] ?? [];

        // Populate CTA fields
        foreach (['cta_title', 'cta_description', 'cta_button_text'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Combine individual language fields back into JSON translations for main fields
        foreach (['name', 'description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Combine hero section fields
        foreach (['hero_subtitle', 'hero_title', 'hero_description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Combine role focus fields
        foreach (['role_focus_title', 'role_focus_description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform role_focus_items from [['item' => 'text']] to ['text'] and combine into JSON
        $roleFocusItemsMs = array_map(fn ($item) => $item['item'] ?? $item, $data['role_focus_items'] ?? []);
        $roleFocusItemsEn = array_map(fn ($item) => $item['item'] ?? $item, $data['role_focus_items_en'] ?? []);
        $data['role_focus_items_translations'] = json_encode([
            'ms' => $roleFocusItemsMs,
            'en' => $roleFocusItemsEn,
        ]);
        unset($data['role_focus_items'], $data['role_focus_items_en']);

        // Combine company summary fields
        foreach (['company_summary_title', 'company_summary_footer'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform company_summary_items from repeater format to JSON
        $data['company_summary_items_translations'] = json_encode([
            'ms' => $data['company_summary_items'] ?? [],
            'en' => $data['company_summary_items_en'] ?? [],
        ]);
        unset($data['company_summary_items'], $data['company_summary_items_en']);

        // Combine org chart title
        $data['org_chart_title_translations'] = json_encode([
            'ms' => $data['org_chart_title'] ?? null,
            'en' => $data['org_chart_title_en'] ?? null,
        ]);
        unset($data['org_chart_title_en']);

        // Transform org_chart_items from repeater format to JSON
        $data['org_chart_items_translations'] = json_encode([
            'ms' => $data['org_chart_items'] ?? [],
            'en' => $data['org_chart_items_en'] ?? [],
        ]);
        unset($data['org_chart_items'], $data['org_chart_items_en']);

        // Combine CTA fields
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
