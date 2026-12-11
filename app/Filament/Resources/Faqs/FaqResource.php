<?php

namespace App\Filament\Resources\Faqs;

use App\Models\Faq;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use UnitEnum;

/**
 * The questions and answers on each page. They also feed the FAQ data
 * that Google reads, so every answer can appear in search results.
 */
class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;
    protected static string|UnitEnum|null $navigationGroup = 'Website content';
    protected static ?string $navigationLabel = 'FAQs';
    protected static ?string $modelLabel = 'FAQ';
    protected static ?string $pluralModelLabel = 'FAQs';
    protected static ?int $navigationSort = 21;
    protected static ?string $recordTitleAttribute = 'question';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('page')->label('Shown on')->options(Faq::PAGES)->required(),
            Toggle::make('is_active')->label('Show on the website')->default(true)->inline(false),
            TextInput::make('question')->required()->maxLength(255)->columnSpanFull(),
            RichEditor::make('answer')
                ->required()
                ->toolbarButtons([['bold', 'italic', 'link'], ['bulletList', 'orderedList'], ['undo', 'redo']])
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->weight('bold')->wrap()->searchable(),
                TextColumn::make('page')->label('Page')->formatStateUsing(fn (string $state) => Faq::PAGES[$state] ?? $state)->badge(),
                ToggleColumn::make('is_active')->label('Shown'),
            ])
            ->defaultGroup(Group::make('page')->label('Page')->getTitleFromRecordUsing(fn (Faq $record) => Faq::PAGES[$record->page] ?? $record->page))
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->filters([SelectFilter::make('page')->options(Faq::PAGES)])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->paginated([25, 50, 'all']);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFaqs::route('/'),
            'create' => CreateFaq::route('/create'),
            'edit' => EditFaq::route('/{record}/edit'),
        ];
    }
}
