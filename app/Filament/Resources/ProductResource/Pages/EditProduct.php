<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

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
        foreach (['name', 'description', 'features'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }
        
        // Transform features from ['text'] to [['feature' => 'text']] for Repeater
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = array_map(function ($item) {
                return ['feature' => $item];
            }, $data['features']);
        }
        
        if (isset($data['features_en']) && is_array($data['features_en'])) {
            $data['features_en'] = array_map(function ($item) {
                return ['feature' => $item];
            }, $data['features_en']);
        }
        
        // Sales page translations
        foreach (['hero_title', 'hero_description', 'usage_title', 'purchase_title', 'purchase_description'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }
        
        // Handle benefits translations
        $benefitsTranslations = $getTranslations($data['benefits_translations'] ?? []);
        $data['benefits'] = $benefitsTranslations['ms'] ?? $data['benefits'] ?? [];
        $data['benefits_en'] = $benefitsTranslations['en'] ?? [];
        
        // Handle usage_instructions translations
        $usageTranslations = $getTranslations($data['usage_instructions_translations'] ?? []);
        $data['usage_instructions'] = $usageTranslations['ms'] ?? $data['usage_instructions'] ?? [];
        $data['usage_instructions_en'] = $usageTranslations['en'] ?? [];
        
        // Transform benefits from arrays to repeater format
        if (isset($data['benefits']) && is_array($data['benefits'])) {
            $data['benefits'] = array_map(function ($item) {
                return is_string($item) ? ['benefit' => $item] : (is_array($item) && isset($item['benefit']) ? $item : ['benefit' => '']);
            }, $data['benefits']);
        }
        
        if (isset($data['benefits_en']) && is_array($data['benefits_en'])) {
            $data['benefits_en'] = array_map(function ($item) {
                return is_string($item) ? ['benefit' => $item] : (is_array($item) && isset($item['benefit']) ? $item : ['benefit' => '']);
            }, $data['benefits_en']);
        }
        
        // Transform usage_instructions from arrays to repeater format
        if (isset($data['usage_instructions']) && is_array($data['usage_instructions'])) {
            $data['usage_instructions'] = array_map(function ($item) {
                return is_string($item) ? ['instruction' => $item] : (is_array($item) && isset($item['instruction']) ? $item : ['instruction' => '']);
            }, $data['usage_instructions']);
        }
        
        if (isset($data['usage_instructions_en']) && is_array($data['usage_instructions_en'])) {
            $data['usage_instructions_en'] = array_map(function ($item) {
                return is_string($item) ? ['instruction' => $item] : (is_array($item) && isset($item['instruction']) ? $item : ['instruction' => '']);
            }, $data['usage_instructions_en']);
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Combine individual language fields back into JSON translations
        foreach (['name', 'description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }
        
        // Transform features from [['feature' => 'text']] to ['text']
        $featuresMs = [];
        if (isset($data['features']) && is_array($data['features'])) {
            $featuresMs = array_map(function ($item) {
                return is_array($item) && isset($item['feature']) ? $item['feature'] : $item;
            }, $data['features']);
        }
        
        $featuresEn = [];
        if (isset($data['features_en']) && is_array($data['features_en'])) {
            $featuresEn = array_map(function ($item) {
                return is_array($item) && isset($item['feature']) ? $item['feature'] : $item;
            }, $data['features_en']);
        }
        
        $data['features_translations'] = json_encode([
            'ms' => $featuresMs,
            'en' => $featuresEn,
        ]);
        unset($data['features'], $data['features_en']);
        
        // Sales page translations
        foreach (['hero_title', 'hero_description', 'usage_title', 'purchase_title', 'purchase_description'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }
        
        // Transform benefits and usage_instructions
        $benefitsMs = [];
        if (isset($data['benefits']) && is_array($data['benefits'])) {
            $benefitsMs = array_map(function ($item) {
                return is_array($item) && isset($item['benefit']) ? $item['benefit'] : $item;
            }, $data['benefits']);
        }
        
        $benefitsEn = [];
        if (isset($data['benefits_en']) && is_array($data['benefits_en'])) {
            $benefitsEn = array_map(function ($item) {
                return is_array($item) && isset($item['benefit']) ? $item['benefit'] : $item;
            }, $data['benefits_en']);
        }
        
        $data['benefits_translations'] = json_encode([
            'ms' => $benefitsMs,
            'en' => $benefitsEn,
        ]);
        unset($data['benefits'], $data['benefits_en']);
        
        $usageMs = [];
        if (isset($data['usage_instructions']) && is_array($data['usage_instructions'])) {
            $usageMs = array_map(function ($item) {
                return is_array($item) && isset($item['instruction']) ? $item['instruction'] : $item;
            }, $data['usage_instructions']);
        }
        
        $usageEn = [];
        if (isset($data['usage_instructions_en']) && is_array($data['usage_instructions_en'])) {
            $usageEn = array_map(function ($item) {
                return is_array($item) && isset($item['instruction']) ? $item['instruction'] : $item;
            }, $data['usage_instructions_en']);
        }
        
        $data['usage_instructions_translations'] = json_encode([
            'ms' => $usageMs,
            'en' => $usageEn,
        ]);
        unset($data['usage_instructions'], $data['usage_instructions_en']);

        return $data;
    }
}
