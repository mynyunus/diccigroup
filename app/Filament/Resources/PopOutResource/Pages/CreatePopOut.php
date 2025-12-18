<?php

namespace App\Filament\Resources\PopOutResource\Pages;

use App\Filament\Resources\PopOutResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePopOut extends CreateRecord
{
    protected static string $resource = PopOutResource::class;

    public ?string $maxContentWidth = 'full';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle translations
        foreach (['title', 'content', 'button_text'] as $field) {
            $data[$field . '_translations'] = json_encode([
                'ms' => $data[$field] ?? null,
                'en' => $data[$field . '_en'] ?? null,
            ]);
            unset($data[$field . '_en']);
        }

        return $data;
    }
}
