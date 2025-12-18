<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubsidiaryServiceResource\Pages;
use App\Filament\Resources\SubsidiaryServiceResource\RelationManagers;
use App\Models\SubsidiaryService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubsidiaryServiceResource extends Resource
{
    protected static ?string $model = SubsidiaryService::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    
    protected static ?string $navigationLabel = 'Anak Syarikat';
    
    protected static ?string $modelLabel = 'Anak Syarikat';
    
    protected static ?string $pluralModelLabel = 'Anak Syarikat';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Utama')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Anak Syarikat')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Textarea::make('description')
                            ->label('Penerangan')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Paparan & Tetapan')
                    ->schema([
                        Forms\Components\Select::make('icon')
                            ->label('Ikon')
                            ->options([
                                'flux' => 'Dicci Flux (Pemasaran)',
                                'impact' => 'Dicci Impact (Networking)',
                                'hub' => 'Dicci Hub (Logistik)',
                                'empyre' => 'Dicci Empyre (CRM)',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('icon_color')
                            ->label('Warna Ikon')
                            ->helperText('Contoh: #0A3D45, #D6B467, emerald, purple')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('route_name')
                            ->label('Nama Route')
                            ->helperText('Contoh: subsidiaries.flux')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('order')
                            ->label('Susunan')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->helperText('Nombor lebih kecil akan dipaparkan dahulu'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),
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
                Tables\Columns\TextColumn::make('icon')
                    ->label('Ikon')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'flux' => 'info',
                        'impact' => 'warning',
                        'hub' => 'success',
                        'empyre' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('order')
                    ->label('Susunan')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dicipta')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif sahaja')
                    ->falseLabel('Tidak aktif sahaja'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order');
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
            'index' => Pages\ListSubsidiaryServices::route('/'),
            'create' => Pages\CreateSubsidiaryService::route('/create'),
            'edit' => Pages\EditSubsidiaryService::route('/{record}/edit'),
        ];
    }
}
