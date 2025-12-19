<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactMessageResource\Pages;
use App\Filament\Resources\ContactMessageResource\RelationManagers;
use App\Models\ContactMessage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    
    protected static ?string $navigationLabel = 'Mesej Pelanggan';
    
    protected static ?int $navigationSort = 8;
    
    protected static ?string $modelLabel = 'Mesej';
    
    protected static ?string $pluralModelLabel = 'Mesej Pelanggan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('subject')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\ViewField::make('attachment')
                    ->label('Lampiran')
                    ->view('filament.contact-message-attachment')
                    ->visible(fn ($record) => $record && $record->attachment)
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_read')
                    ->label('Dibaca')
                    ->default(false)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mel')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\IconColumn::make('attachment')
                    ->label('Lampiran')
                    ->boolean()
                    ->trueIcon('heroicon-o-paper-clip')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('success')
                    ->falseColor('gray'),
                Tables\Columns\IconColumn::make('is_read')
                    ->label('Dibaca')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dihantar')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dikemaskini')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_read')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Dibaca sahaja')
                    ->falseLabel('Belum dibaca sahaja'),
                Tables\Filters\TernaryFilter::make('attachment')
                    ->label('Lampiran')
                    ->placeholder('Semua')
                    ->trueLabel('Ada lampiran')
                    ->falseLabel('Tiada lampiran')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('attachment'),
                        false: fn ($query) => $query->whereNull('attachment'),
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->after(function ($record) {
                        // Auto-mark as read when viewing from table
                        if (!$record->is_read) {
                            $record->update(['is_read' => true]);
                        }
                    }),
                Tables\Actions\EditAction::make()
                    ->after(function ($record) {
                        // Auto-mark as read when editing from table
                        if (!$record->is_read) {
                            $record->update(['is_read' => true]);
                        }
                    }),
                Tables\Actions\Action::make('download_attachment')
                    ->label('Muat Turun Lampiran')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record->attachment ? asset('storage/' . $record->attachment) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->attachment)
                    ->color('success'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactMessages::route('/'),
            'create' => Pages\CreateContactMessage::route('/create'),
            'view' => Pages\ViewContactMessage::route('/{record}'),
            'edit' => Pages\EditContactMessage::route('/{record}/edit'),
        ];
    }
}
