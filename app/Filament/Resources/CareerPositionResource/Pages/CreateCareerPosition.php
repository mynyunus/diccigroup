<?php

namespace App\Filament\Resources\CareerPositionResource\Pages;

use App\Filament\Resources\CareerPositionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCareerPosition extends CreateRecord
{
    protected static string $resource = CareerPositionResource::class;

    public ?string $maxContentWidth = 'full';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle translations
        foreach (['title', 'department', 'description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        // Transform responsibilities from repeater format to array of strings
        $responsibilitiesMs = [];
        if (isset($data['responsibilities']) && is_array($data['responsibilities'])) {
            $responsibilitiesMs = array_map(function ($item) {
                return is_array($item) && isset($item['responsibility']) ? $item['responsibility'] : $item;
            }, $data['responsibilities']);
        }
        $responsibilitiesEn = [];
        if (isset($data['responsibilities_en']) && is_array($data['responsibilities_en'])) {
            $responsibilitiesEn = array_map(function ($item) {
                return is_array($item) && isset($item['responsibility']) ? $item['responsibility'] : $item;
            }, $data['responsibilities_en']);
        }
        $data['responsibilities_translations'] = json_encode([
            'ms' => $responsibilitiesMs,
            'en' => $responsibilitiesEn,
        ]);
        unset($data['responsibilities'], $data['responsibilities_en']);

        // Transform requirements from repeater format to array of strings
        $requirementsMs = [];
        if (isset($data['requirements']) && is_array($data['requirements'])) {
            $requirementsMs = array_map(function ($item) {
                return is_array($item) && isset($item['requirement']) ? $item['requirement'] : $item;
            }, $data['requirements']);
        }
        $requirementsEn = [];
        if (isset($data['requirements_en']) && is_array($data['requirements_en'])) {
            $requirementsEn = array_map(function ($item) {
                return is_array($item) && isset($item['requirement']) ? $item['requirement'] : $item;
            }, $data['requirements_en']);
        }
        $data['requirements_translations'] = json_encode([
            'ms' => $requirementsMs,
            'en' => $requirementsEn,
        ]);
        unset($data['requirements'], $data['requirements_en']);

        return $data;
    }
}
