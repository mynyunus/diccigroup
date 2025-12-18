<?php

namespace App\Filament\Resources\CareerPositionResource\Pages;

use App\Filament\Resources\CareerPositionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCareerPosition extends EditRecord
{
    protected static string $resource = CareerPositionResource::class;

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

        // Populate individual language fields from JSON translations
        foreach (['title', 'department', 'description'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        // Transform responsibilities from ['text'] to [['responsibility' => 'text']] for Repeater
        $responsibilitiesTranslations = $getTranslations($data['responsibilities_translations'] ?? []);
        $responsibilitiesMs = $responsibilitiesTranslations['ms'] ?? [];
        $responsibilitiesEn = $responsibilitiesTranslations['en'] ?? [];
        $data['responsibilities'] = array_map(fn ($item) => ['responsibility' => $item], $responsibilitiesMs);
        $data['responsibilities_en'] = array_map(fn ($item) => ['responsibility' => $item], $responsibilitiesEn);

        // Transform requirements from ['text'] to [['requirement' => 'text']] for Repeater
        $requirementsTranslations = $getTranslations($data['requirements_translations'] ?? []);
        $requirementsMs = $requirementsTranslations['ms'] ?? [];
        $requirementsEn = $requirementsTranslations['en'] ?? [];
        $data['requirements'] = array_map(fn ($item) => ['requirement' => $item], $requirementsMs);
        $data['requirements_en'] = array_map(fn ($item) => ['requirement' => $item], $requirementsEn);

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Combine individual language fields back into JSON translations
        foreach (['title', 'department', 'description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform responsibilities from [['responsibility' => 'text']] to ['text'] and combine into JSON
        $responsibilitiesMs = array_map(fn ($item) => $item['responsibility'] ?? $item, $data['responsibilities'] ?? []);
        $responsibilitiesEn = array_map(fn ($item) => $item['responsibility'] ?? $item, $data['responsibilities_en'] ?? []);
        $data['responsibilities_translations'] = json_encode([
            'ms' => $responsibilitiesMs,
            'en' => $responsibilitiesEn,
        ]);
        unset($data['responsibilities'], $data['responsibilities_en']);

        // Transform requirements from [['requirement' => 'text']] to ['text'] and combine into JSON
        $requirementsMs = array_map(fn ($item) => $item['requirement'] ?? $item, $data['requirements'] ?? []);
        $requirementsEn = array_map(fn ($item) => $item['requirement'] ?? $item, $data['requirements_en'] ?? []);
        $data['requirements_translations'] = json_encode([
            'ms' => $requirementsMs,
            'en' => $requirementsEn,
        ]);
        unset($data['requirements'], $data['requirements_en']);

        return $data;
    }
}
