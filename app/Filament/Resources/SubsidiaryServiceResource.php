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
    
    protected static ?int $navigationSort = 6;
    
    protected static ?string $modelLabel = 'Anak Syarikat';
    
    protected static ?string $pluralModelLabel = 'Anak Syarikat';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('SubsidiaryTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Maklumat Utama')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Forms\Components\Section::make('Maklumat Anak Syarikat')
                                    ->description('Isi maklumat asas anak syarikat dalam Bahasa Malaysia dan English')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('LanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name')
                                                            ->label('Nama Anak Syarikat')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->live(onBlur: true)
                                                            ->afterStateUpdated(function ($state, Forms\Set $set, $get) {
                                                                if (!$get('slug')) {
                                                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                                                }
                                                            })
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('description')
                                                            ->label('Penerangan')
                                                            ->required()
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('name_en')
                                                            ->label('Name (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('description_en')
                                                            ->label('Description (English)')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Slug akan di-generate secara automatik dari nama Bahasa Malaysia')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Kandungan Halaman')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Hero Section')
                                    ->description('Kandungan untuk bahagian hero halaman')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('HeroLanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('hero_subtitle')
                                                            ->label('Subtitle Hero')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('hero_title')
                                                            ->label('Tajuk Hero')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('hero_description')
                                                            ->label('Penerangan Hero')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('hero_subtitle_en')
                                                            ->label('Hero Subtitle (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('hero_title_en')
                                                            ->label('Hero Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('hero_description_en')
                                                            ->label('Hero Description (English)')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ])
                                    ->columns(1),
                                Forms\Components\Section::make('Peranan & Fokus')
                                    ->description('Maklumat peranan dan fokus syarikat')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('RoleFocusLanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('role_focus_title')
                                                            ->label('Tajuk Peranan & Fokus')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('role_focus_description')
                                                            ->label('Penerangan Peranan & Fokus')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('role_focus_items')
                                                            ->label('Senarai Item Peranan & Fokus')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('item')
                                                                    ->label('Item')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['item'] ?? null)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('role_focus_title_en')
                                                            ->label('Role & Focus Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('role_focus_description_en')
                                                            ->label('Role & Focus Description (English)')
                                                            ->rows(3)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('role_focus_items_en')
                                                            ->label('Role & Focus Items List (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('item')
                                                                    ->label('Item')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => $state['item'] ?? null)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ])
                                    ->columns(1),
                                Forms\Components\Section::make('Ringkasan Syarikat')
                                    ->description('Maklumat ringkasan syarikat')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('CompanySummaryLanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('company_summary_title')
                                                            ->label('Tajuk Ringkasan Syarikat')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('company_summary_items')
                                                            ->label('Item Ringkasan Syarikat')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('label')
                                                                    ->label('Label')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                                Forms\Components\TextInput::make('value')
                                                                    ->label('Nilai')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? '') . ': ' . ($state['value'] ?? ''))
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('company_summary_footer')
                                                            ->label('Footer Ringkasan Syarikat')
                                                            ->rows(2)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('company_summary_title_en')
                                                            ->label('Company Summary Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('company_summary_items_en')
                                                            ->label('Company Summary Items (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('label')
                                                                    ->label('Label')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                                Forms\Components\TextInput::make('value')
                                                                    ->label('Value')
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? '') . ': ' . ($state['value'] ?? ''))
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('company_summary_footer_en')
                                                            ->label('Company Summary Footer (English)')
                                                            ->rows(2)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ])
                                    ->columns(1),
                                Forms\Components\Section::make('Carta Organisasi')
                                    ->description('Struktur organisasi syarikat')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('OrgChartLanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('org_chart_title')
                                                            ->label('Tajuk Carta Organisasi')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('org_chart_items')
                                                            ->label('Item Carta Organisasi')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('unit_title')
                                                                    ->label('Tajuk Unit')
                                                                    ->maxLength(255),
                                                                Forms\Components\TextInput::make('position_title')
                                                                    ->label('Tajuk Jawatan')
                                                                    ->maxLength(255),
                                                                Forms\Components\Textarea::make('position_description')
                                                                    ->label('Penerangan Jawatan')
                                                                    ->rows(2),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => ($state['position_title'] ?? '') . ' - ' . ($state['unit_title'] ?? ''))
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('org_chart_title_en')
                                                            ->label('Organization Chart Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Repeater::make('org_chart_items_en')
                                                            ->label('Organization Chart Items (English)')
                                                            ->schema([
                                                                Forms\Components\TextInput::make('unit_title')
                                                                    ->label('Unit Title')
                                                                    ->maxLength(255),
                                                                Forms\Components\TextInput::make('position_title')
                                                                    ->label('Position Title')
                                                                    ->maxLength(255),
                                                                Forms\Components\Textarea::make('position_description')
                                                                    ->label('Position Description')
                                                                    ->rows(2),
                                                            ])
                                                            ->defaultItems(1)
                                                            ->collapsible()
                                                            ->itemLabel(fn (array $state): ?string => ($state['position_title'] ?? '') . ' - ' . ($state['unit_title'] ?? ''))
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ])
                                    ->columns(1),
                                Forms\Components\Section::make('Call to Action')
                                    ->description('Kandungan untuk bahagian call-to-action')
                                    ->collapsible()
                                    ->schema([
                                        Forms\Components\Tabs::make('CTALanguageTabs')
                                            ->tabs([
                                                Forms\Components\Tabs\Tab::make('Bahasa Malaysia')
                                                    ->icon('heroicon-o-flag')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('cta_title')
                                                            ->label('Tajuk CTA')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('cta_description')
                                                            ->label('Penerangan CTA')
                                                            ->rows(2)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('cta_button_text')
                                                            ->label('Teks Butang CTA')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                    ]),
                                                Forms\Components\Tabs\Tab::make('English')
                                                    ->icon('heroicon-o-language')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('cta_title_en')
                                                            ->label('CTA Title (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                        Forms\Components\Textarea::make('cta_description_en')
                                                            ->label('CTA Description (English)')
                                                            ->rows(2)
                                                            ->columnSpanFull(),
                                                        Forms\Components\TextInput::make('cta_button_text_en')
                                                            ->label('CTA Button Text (English)')
                                                            ->maxLength(255)
                                                            ->columnSpanFull(),
                                                    ]),
                                            ]),
                                    ])
                                    ->columns(1),
                            ]),
                        Forms\Components\Tabs\Tab::make('Paparan & Tetapan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Forms\Components\Section::make('Tetapan Paparan')
                                    ->description('Konfigurasi paparan dan status anak syarikat')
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
                            ]),
                    ]),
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
