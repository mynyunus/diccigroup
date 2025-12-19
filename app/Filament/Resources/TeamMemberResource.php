<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamMemberResource\Pages;
use App\Filament\Resources\TeamMemberResource\RelationManagers;
use App\Models\TeamMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Pasukan';
    
    protected static ?int $navigationSort = 5;
    
    protected static ?string $modelLabel = 'Ahli Pasukan';
    
    protected static ?string $pluralModelLabel = 'Ahli Pasukan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Maklumat Utama')
                    ->schema([
                        Forms\Components\Tabs::make('LanguageTabs')
                            ->tabs([
                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Nama')
                                            ->required()
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('position')
                                            ->label('Jawatan')
                                            ->required()
                                            ->maxLength(255),
                                        Forms\Components\Textarea::make('description')
                                            ->label('Penerangan')
                                            ->rows(3),
                                    ]),
                                Forms\Components\Tabs\Tab::make('English')
                                    ->schema([
                                        Forms\Components\TextInput::make('name_en')
                                            ->label('Name (English)')
                                            ->maxLength(255),
                                        Forms\Components\TextInput::make('position_en')
                                            ->label('Position (English)')
                                            ->maxLength(255),
                                        Forms\Components\Textarea::make('description_en')
                                            ->label('Description (English)')
                                            ->rows(3),
                                    ]),
                            ]),
                    ])
                    ->columns(1),
                Forms\Components\Section::make('Paparan')
                    ->schema([
                        Forms\Components\FileUpload::make('image')
                            ->label('Gambar')
                            ->image()
                            ->disk('public')
                            ->directory('team_png')
                            ->visibility('public')
                            ->helperText('Jika tidak ada gambar, sistem akan guna initials dengan gradient background')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('initials')
                            ->label('Initials')
                            ->maxLength(10)
                            ->helperText('Contoh: ZA, AM, AD (untuk paparan jika tiada gambar)'),
                        Forms\Components\TextInput::make('gradient_color')
                            ->label('Warna Gradient')
                            ->helperText('Contoh: from-[#0A3D45] to-[#072a30] atau from-emerald-500 to-emerald-700')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Tetapan')
                    ->schema([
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
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => $record->initials ? null : null),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Jawatan')
                    ->searchable(),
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
            'index' => Pages\ListTeamMembers::route('/'),
            'create' => Pages\CreateTeamMember::route('/create'),
            'edit' => Pages\EditTeamMember::route('/{record}/edit'),
        ];
    }
}
