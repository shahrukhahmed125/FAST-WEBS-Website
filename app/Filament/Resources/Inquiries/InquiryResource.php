<?php

namespace App\Filament\Resources\Inquiries;

use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Everything sent from the website's forms. The details are read-only;
 * the team tracks each lead with a status and private notes.
 */
class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;
    protected static string|UnitEnum|null $navigationGroup = 'Leads';
    protected static ?string $navigationLabel = 'Inquiries';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        $new = Inquiry::where('status', 'new')->count();

        return $new ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'new' => 'warning',
            'contacted' => 'info',
            'call_booked' => 'primary',
            'won' => 'success',
            default => 'gray',
        };
    }

    /** The team's fields: status and private notes. */
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('status')->options(Inquiry::STATUSES)->required(),
            Textarea::make('notes')->label('Private notes')->rows(6)->columnSpanFull(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contact')
                ->schema([
                    TextEntry::make('name')->weight('bold'),
                    TextEntry::make('email')->copyable()->url(fn (Inquiry $record) => 'mailto:' . $record->email),
                    TextEntry::make('phone')->placeholder('Not given')->copyable(),
                    TextEntry::make('business')->placeholder('Not given'),
                    TextEntry::make('service')->label('Interested in')->badge()->placeholder('Not given'),
                    TextEntry::make('best_time')->label('Best time for a call')->placeholder('Not given'),
                    TextEntry::make('time_zone')->label('Their time zone')->placeholder('Unknown'),
                    TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (string $state) => Inquiry::STATUSES[$state] ?? $state)
                        ->color(fn (string $state) => self::statusColor($state)),
                ])
                ->columns(4)
                ->columnSpanFull(),
            Section::make('Message')
                ->schema([
                    TextEntry::make('message')->hiddenLabel()->placeholder('No message')->prose()->formatStateUsing(fn (?string $state) => nl2br(e((string) $state)))->html(),
                ])
                ->visible(fn (Inquiry $record) => filled($record->message) || ! $record->hasBrief())
                ->columnSpanFull(),
            Section::make('Website questionnaire')
                ->description('Use "Download for Claude" at the top to get these answers as one file for the build.')
                ->schema([
                    TextEntry::make('details')->hiddenLabel()->formatStateUsing(fn (?string $state, Inquiry $record) => $record->answersHtml())->html(),
                ])
                ->visible(fn (Inquiry $record) => $record->hasBrief())
                ->collapsible()
                ->columnSpanFull(),
            Section::make('Private notes')
                ->schema([TextEntry::make('notes')->hiddenLabel()->placeholder('No notes yet')->formatStateUsing(fn (?string $state) => nl2br(e((string) $state)))->html()])
                ->columnSpanFull(),
            Section::make('Where it came from')
                ->schema([
                    TextEntry::make('form'),
                    TextEntry::make('cta')->label('Button pressed')->placeholder('-'),
                    TextEntry::make('page')->label('Page')->placeholder('-'),
                    TextEntry::make('created_at')->label('Received')->dateTime('D j M Y, H:i'),
                    TextEntry::make('ip_address')->label('IP address')->placeholder('-'),
                ])
                ->columns(5)
                ->collapsed()
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Received')->since()->sortable()->tooltip(fn (Inquiry $record) => $record->created_at->format('D j M Y, H:i')),
                TextColumn::make('name')->weight('bold')->searchable()->description(fn (Inquiry $record) => $record->business),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->searchable()->toggleable()->placeholder('-'),
                TextColumn::make('service')->label('Interested in')->badge()->placeholder('-'),
                TextColumn::make('form')->badge()->color('gray')->toggleable(),
                SelectColumn::make('status')->options(Inquiry::STATUSES)->selectablePlaceholder(false),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(Inquiry::STATUSES),
                SelectFilter::make('form')->options([
                    'Website inquiry' => 'Request popup',
                    'Contact form' => 'Contact form',
                    'Website brief' => 'Website brief',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('reply')
                    ->label('Reply')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('gray')
                    ->url(fn (Inquiry $record) => 'mailto:' . $record->email . '?subject=' . rawurlencode('Re: your FAST WEBS request')),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->emptyStateHeading('No inquiries yet')
            ->emptyStateDescription('Requests from the website’s forms will appear here.');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInquiries::route('/'),
            'view' => ViewInquiry::route('/{record}'),
            'edit' => EditInquiry::route('/{record}/edit'),
        ];
    }
}
