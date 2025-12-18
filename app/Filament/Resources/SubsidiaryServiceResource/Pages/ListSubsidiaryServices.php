<?php

namespace App\Filament\Resources\SubsidiaryServiceResource\Pages;

use App\Filament\Resources\SubsidiaryServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSubsidiaryServices extends ListRecords
{
    protected static string $resource = SubsidiaryServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
