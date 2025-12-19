<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    
    protected static ?string $navigationLabel = 'Produk';
    
    protected static ?int $navigationSort = 2;
    
    protected static ?string $modelLabel = 'Produk';
    
    protected static ?string $pluralModelLabel = 'Produk';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('ProductTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Maklumat Utama')
                            ->schema([
                                Forms\Components\Section::make('Maklumat Produk')
                                    ->schema([
                                        Forms\Components\Tabs::make('LanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name')
                                                            ->label('Nama Produk')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function ($state, Forms\Set $set, $get) {
                                                                if (!$get('slug')) {
                                                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                                                }
                                                            }),
                                                        Forms\Components\Textarea::make('description')
                                                            ->label('Penerangan')
                                                            ->required()
                                                            ->rows(3),
                                                        Forms\Components\Textarea::make('intro')
                                                            ->label('Pengenalan Ringkas')
                                                            ->rows(2),
                                                        Forms\Components\Repeater::make('features')
                                                            ->label('Senarai Ciri-ciri')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('feature')
                                                                    ->label('Ciri-ciri')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name_en')
                                                            ->label('Product Name (English)')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('description_en')
                                                            ->label('Description (English)')
                                                            ->rows(3),
                                                        Forms\Components\Textarea::make('intro_en')
                                                            ->label('Introduction (English)')
                                                            ->rows(2),
                                                        Forms\Components\Repeater::make('features_en')
                                                            ->label('Features List (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('feature')
                                                                    ->label('Feature')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                    ]),
                                            ]),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Sales Page')
                            ->schema([
                                Forms\Components\Section::make('Kandungan Sales Page')
                                    ->schema([
                                        Forms\Components\Tabs::make('SalesLanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('hero_title')
                                                            ->label('Hero Title')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('hero_description')
                                                            ->label('Hero Description')
                                                            ->rows(3),
                                                        Forms\Components\Repeater::make('benefits')
                                                            ->label('Kelebihan Utama')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('benefit')
                                                                    ->label('Kelebihan')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                        Forms\Components\TextInput::make('usage_title')
                                                            ->label('Tajuk Cara Penggunaan')
                                                            ->maxLength(255),
                                                        Forms\Components\Repeater::make('usage_instructions')
                                                            ->label('Arahan Penggunaan')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('instruction')
                                                                    ->label('Arahan')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                        Forms\Components\TextInput::make('purchase_title')
                                                            ->label('Tajuk Pilihan Pembelian')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('purchase_description')
                                                            ->label('Penerangan Pilihan Pembelian')
                                                            ->rows(2),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('hero_title_en')
                                                            ->label('Hero Title (English)')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('hero_description_en')
                                                            ->label('Hero Description (English)')
                                                            ->rows(3),
                                                        Forms\Components\Repeater::make('benefits_en')
                                                            ->label('Key Benefits (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('benefit')
                                                                    ->label('Benefit')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                        Forms\Components\TextInput::make('usage_title_en')
                                                            ->label('Usage Title (English)')
                                                            ->maxLength(255),
                                                        Forms\Components\Repeater::make('usage_instructions_en')
                                                            ->label('Usage Instructions (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('instruction')
                                                                    ->label('Instruction')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1),
                                                        Forms\Components\TextInput::make('purchase_title_en')
                                                            ->label('Purchase Title (English)')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('purchase_description_en')
                                                            ->label('Purchase Description (English)')
                                                            ->rows(2),
                                                    ]),
                                            ]),
                                        Forms\Components\Section::make('Purchase Links')
                                            ->schema([
                                                Forms\Components\TextInput::make('website_url')
                                                    ->label('Website URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('tiktok_url')
                                                    ->label('TikTok Shop URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('shopee_url')
                                                    ->label('Shopee URL')
                                                    ->url()
                                                    ->maxLength(255),
                                            ])
                                            ->columns(3),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paparan & Tetapan')
                            ->schema([
                                Forms\Components\Section::make('Tetapan')
                                    ->schema([
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Gambar Produk')
                                            ->image()
                                            ->disk('public')
                                            ->directory('produk_img')
                                            ->visibility('public')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('route_name')
                                            ->label('Nama Route')
                                            ->helperText('Contoh: products.jus-arabic-gold')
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
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
