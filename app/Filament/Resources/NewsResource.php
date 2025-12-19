<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Filament\Resources\NewsResource\RelationManagers;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Berita';
    
    protected static ?int $navigationSort = 3;

    protected static ?string $pluralLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('NewsTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Kandungan')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Maklumat Utama')
                                    ->description('Isi kandungan berita dalam Bahasa Malaysia dan English')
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
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function ($state, callable $set) {
                                                                $set('slug', \Str::slug($state));
                                                            })
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('excerpt')
                                                            ->label('Ringkasan')
                                                            ->maxLength(500)
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\RichEditor::make('content')
                                                            ->label('Kandungan')
                                                            ->columnSpanFull()
                                                            ->toolbarButtons([
                                                                'bold',
                                                                'italic',
                                                                'underline',
                                                                'bulletList',
                                                                'orderedList',
                                                                'link',
                                                                'blockquote',
                                                            ]),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('title_en')
                                                            ->label('Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('excerpt_en')
                                                            ->label('Excerpt (English)')
                                                            ->maxLength(500)
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\RichEditor::make('content_en')
                                                            ->label('Content (English)')
                                                            ->columnSpanFull()
                                                            ->toolbarButtons([
                                                                'bold',
                                                                'italic',
                                                                'underline',
                                                                'bulletList',
                                                                'orderedList',
                                                                'link',
                                                                'blockquote',
                                                            ]),
                                                    ]),
                                            ]),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Slug akan di-generate secara automatik dari tajuk Bahasa Malaysia')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paparan & Status')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Section::make('Tetapan Paparan')
                                    ->description('Konfigurasi paparan dan status berita')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Gambar Utama')
                                            ->image()
                                            ->disk('public')
                                            ->directory('news')
                                            ->imageEditor()
                                            ->imageResizeMode('cover')
                                            ->imageCropAspectRatio('16:9')
                                            ->imagePreviewHeight('200')
                                            ->columnSpanFull(),
                                        Forms\Components\DateTimePicker::make('published_at')
                                            ->label('Tarikh Terbit')
                                            ->default(now()),
                                        Forms\Components\Select::make('status')
                                            ->label('Status')
                                            ->options([
                                                'draft' => 'Draf',
                                                'published' => 'Diterbitkan',
                                                'archived' => 'Diarkib',
                                            ])
                                            ->default('published'),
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
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('excerpt')
                    ->label('Ringkasan')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tarikh Terbit')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        'archived' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dicipta')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draf',
                        'published' => 'Diterbitkan',
                        'archived' => 'Diarkib',
                    ]),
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
            ->defaultSort('published_at', 'desc');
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
