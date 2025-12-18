<?php

namespace App\Filament\Resources\PopOutResource\Pages;

use App\Filament\Resources\PopOutResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPopOuts extends ListRecords
{
    protected static string $resource = PopOutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
