<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PopOutResource\Pages;
use App\Filament\Resources\PopOutResource\RelationManagers;
use App\Models\PopOut;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PopOutResource extends Resource
{
    protected static ?string $model = PopOut::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    
    protected static ?string $navigationLabel = 'Pop Out';
    
    protected static ?int $navigationSort = 7;
    
    protected static ?string $modelLabel = 'Pop Out';
    
    protected static ?string $pluralModelLabel = 'Pop Out';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('PopOutTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Kandungan')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Maklumat Utama')
                                    ->description('Isi maklumat pop out dalam Bahasa Malaysia dan English')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('LanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title')
                                                            ->label('Tajuk')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\RichEditor::make('content')
                                                            ->label('Kandungan')
                                                            ->required()
                                                            ->toolbarButtons([
                                                                'bold',
                                                                'italic',
                                                                'underline',
                                                                'bulletList',
                                                                'orderedList',
                                                            ])
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('button_text')
                                                            ->label('Teks Butang')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->default('Lihat Jawatan')
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title_en')
                                                            ->label('Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\RichEditor::make('content_en')
                                                            ->label('Content (English)')
                                                            ->toolbarButtons([
                                                                'bold',
                                                                'italic',
                                                                'underline',
                                                                'bulletList',
                                                                'orderedList',
                                                            ])
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('button_text_en')
                                                            ->label('Button Text (English)')
                                                            ->maxLength(255)
                                                            ->default('View Positions')
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                        Forms\Components\TextInput::make('cta_url')
                                            ->label('URL Butang')
                                            ->required()
                                            ->url()
                                            ->default('/career')
                                            ->helperText('URL untuk button CTA (contoh: /career)')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paparan & Tetapan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Section::make('Tetapan Paparan')
                                    ->description('Konfigurasi paparan dan status pop out')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Gambar')
                                            ->image()
                                            ->disk('public')
                                            ->directory('pop_outs')
                                            ->visibility('public')
                                            ->helperText('Gambar untuk pop out')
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
                                            ->required()
                                            ->helperText('Pop out akan dipaparkan jika aktif'),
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
                Tables\Columns\TextColumn::make('title')
                    ->label('Tajuk')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order')
                    ->label('Susunan')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dikemaskini')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Aktif')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif sahaja')
                    ->falseLabel('Tidak aktif sahaja'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPopOuts::route('/'),
            'create' => Pages\CreatePopOut::route('/create'),
            'edit' => Pages\EditPopOut::route('/{record}/edit'),
        ];
    }
}
