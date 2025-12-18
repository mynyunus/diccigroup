<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;

    public ?string $maxContentWidth = 'full';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Handle translations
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
