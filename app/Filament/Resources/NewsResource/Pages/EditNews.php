<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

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
        foreach (['title', 'excerpt', 'content'] as $field) {
            $translations = $getTranslations($data[$field . '_translations'] ?? []);
            $data[$field] = $translations['ms'] ?? $data[$field] ?? null;
            $data[$field . '_en'] = $translations['en'] ?? null;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Combine individual language fields back into JSON translations
        foreach (['title', 'excerpt', 'content'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        return $data;
    }
}
