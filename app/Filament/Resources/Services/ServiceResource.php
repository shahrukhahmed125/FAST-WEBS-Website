<?php

namespace App\Filament\Resources\Services;

use App\Models\Service;
use App\Support\SiteIcons;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/**
 * The services and their prices. They appear on the Services page
 * (index, cards and section headings) and on the Pricing page.
 */
class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static string|UnitEnum|null $navigationGroup = 'Website content';
    protected static ?int $navigationSort = 20;
    protected static ?string $recordTitleAttribute = 'name';

    /** Which heading and service the request form opens with. */
    public const INQUIRY_KEYS = [
        'consult' => 'Custom website: book a call',
        'pricing' => 'Custom website: start a website',
        'seo' => 'Search Engine Optimization – SEO',
        'social' => 'Social Media Management – SMM',
        'app' => 'Mobile Application Development',
        'general' => 'General: ask a question',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Service')
                ->schema([
                    TextInput::make('name')->required()->maxLength(120),
                    Select::make('icon')->options(SiteIcons::options())->searchable()->required(),
                    TextInput::make('slug')
                        ->label('Section anchor')
                        ->helperText('The section this service links to on the Services page. Only change it together with the page design.')
                        ->required()
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->disabledOn('edit')
                        ->dehydrated(),
                    Toggle::make('is_active')->label('Show on the website')->default(true)->inline(false),
                    Toggle::make('is_featured')->label('Highlight this card')->inline(false),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Price')
                ->schema([
                    TextInput::make('price_prefix')->label('Currency sign')->placeholder('$')->helperText('Usually $.')->maxLength(20),
                    TextInput::make('price')->numeric()->minValue(0)->helperText('Leave empty for a quoted service. The website shows "Quoted for your business".'),
                    TextInput::make('period')->label('After the price')->placeholder('to start, then $50 a month')->maxLength(60),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Text')
                ->schema([
                    TextInput::make('index_note')->label('Short note in the services list')->maxLength(120),
                    TextInput::make('tagline')->label('Card description')->maxLength(255),
                    Textarea::make('summary')->label('Summary on the Pricing page')->rows(2)->maxLength(400)->columnSpanFull(),
                    Repeater::make('highlights')
                        ->label('Card highlights')
                        ->helperText('The first three also show in the preview card on the Services page.')
                        ->simple(TextInput::make('item')->required()->maxLength(120))
                        ->reorderable()
                        ->maxItems(12)
                        ->columnSpanFull(),
                    TextInput::make('detail_title')->label('Section heading on the Services page')->maxLength(255),
                    Textarea::make('detail_lead')->label('Section introduction')->rows(2)->maxLength(600),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Button')
                ->schema([
                    TextInput::make('button_label')->required()->maxLength(60),
                    Select::make('inquiry_key')->label('Opens the request form for')->options(self::INQUIRY_KEYS)->required(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('bold')->searchable(),
                TextColumn::make('price')
                    ->formatStateUsing(fn (Service $record) => $record->price === null ? 'Quoted' : trim(($record->price_prefix ?? '$') . $record->priceNumber() . ' ' . $record->period)),
                TextColumn::make('tagline')->limit(60)->toggleable()->color('gray'),
                ToggleColumn::make('is_active')->label('Shown'),
                TextColumn::make('updated_at')->label('Last edited')->since()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->recordActions([EditAction::make()])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
