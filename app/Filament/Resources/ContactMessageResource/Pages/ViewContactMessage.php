<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewContactMessage extends ViewRecord
{
    protected static string $resource = ContactMessageResource::class;

    public function mount(int | string $record): void
    {
        parent::mount($record);
        
        // Auto-mark message as read when viewing
        if (!$this->record->is_read) {
            $this->record->update(['is_read' => true]);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('download_attachment')
                ->label('Muat Turun Lampiran')
                ->icon('heroicon-o-arrow-down-tray')
                ->url(fn () => $this->record->attachment ? asset('storage/' . $this->record->attachment) : null)
                ->openUrlInNewTab()
                ->visible(fn () => $this->record->attachment)
                ->color('success'),
        ];
    }
}
