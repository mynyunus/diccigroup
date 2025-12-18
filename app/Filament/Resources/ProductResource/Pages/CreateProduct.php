<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Transform features from [['feature' => 'text']] to ['text']
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = array_map(function ($item) {
                return is_array($item) && isset($item['feature']) ? $item['feature'] : $item;
            }, $data['features']);
        }

        return $data;
    }
}
