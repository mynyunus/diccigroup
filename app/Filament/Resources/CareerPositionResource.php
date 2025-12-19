<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CareerPositionResource\Pages;
use App\Filament\Resources\CareerPositionResource\RelationManagers;
use App\Models\CareerPosition;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CareerPositionResource extends Resource
{
    protected static ?string $model = CareerPosition::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    
    protected static ?string $navigationLabel = 'Kerjaya';
    
    protected static ?int $navigationSort = 4;
    
    protected static ?string $modelLabel = 'Jawatan';
    
    protected static ?string $pluralModelLabel = 'Jawatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('CareerTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Maklumat Utama')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Maklumat Jawatan')
                                    ->description('Isi maklumat jawatan dalam Bahasa Malaysia dan English')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('LanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title')
                                                            ->label('Tajuk Jawatan')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('department')
                                                            ->label('Jabatan')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('description')
                                                            ->label('Penerangan')
                                                            ->required()
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('responsibilities')
                                                            ->label('Tanggungjawab')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('responsibility')
                                                                    ->label('Tanggungjawab')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['responsibility'] ?? null)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('requirements')
                                                            ->label('Keperluan')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('requirement')
                                                                    ->label('Keperluan')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['requirement'] ?? null)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title_en')
                                                            ->label('Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('department_en')
                                                            ->label('Department (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('description_en')
                                                            ->label('Description (English)')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('responsibilities_en')
                                                            ->label('Responsibilities (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('responsibility')
                                                                    ->label('Responsibility')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['responsibility'] ?? null)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('requirements_en')
                                                            ->label('Requirements (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('requirement')
                                                                    ->label('Requirement')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['requirement'] ?? null)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                        Forms\Components\TextInput::make('key')
                                            ->label('Key (Slug)')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Contoh: content_creator, customer_services (untuk identify position)')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paparan & Tetapan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Section::make('Tetapan Paparan')
                                    ->description('Konfigurasi paparan dan status jawatan')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Gambar')
                                            ->image()
                                            ->disk('public')
                                            ->directory('career_positions')
                                            ->visibility('public')
                                            ->helperText('Gambar untuk career card')
                                            ->columnSpanFull(),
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
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Tajuk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('department')
                    ->label('Jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('key')
                    ->label('Key')
                    ->badge()
                    ->color('gray'),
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
            'index' => Pages\ListCareerPositions::route('/'),
            'create' => Pages\CreateCareerPosition::route('/create'),
            'edit' => Pages\EditCareerPosition::route('/{record}/edit'),
        ];
    }
}
