<?php

namespace App\Filament\Pages\Concerns;

use App\Support\SiteIcons;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

/**
 * The homepage's lists: the offer features, the 48-hour process steps and
 * the founder block. Used by the Home Page Content screen.
 */
trait HomepageLists
{
    protected static function offerFeatures(): Repeater
    {
        return Repeater::make('content.offer_features')
            ->label('Offer Features')
            ->helperText('The features listed beside the $50 price card.')
            ->schema([
                Select::make('icon')->label('Icon')->options(SiteIcons::options())->searchable()->required(),
                TextInput::make('title')->label('Title')->required()->maxLength(120),
                Textarea::make('text')->label('Description')->required()->rows(2)->maxLength(400)->columnSpanFull(),
            ])
            ->columns(2)
            ->reorderable()
            ->collapsible()
            ->collapsed()
            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
            ->addActionLabel('Add a feature')
            ->columnSpanFull();
    }

    protected static function processSteps(): Repeater
    {
        return Repeater::make('content.process_steps')
            ->label('Process Steps')
            ->schema([
                TextInput::make('title')->label('Title')->required()->maxLength(60),
                TextInput::make('time')->label('Subtitle')->required()->maxLength(80),
                TextInput::make('label')->label('Progress Label')->helperText('Shown on the progress bar, for example "Day 1".')->required()->maxLength(40),
                Select::make('icon')->label('Icon')->options(SiteIcons::options())->searchable()->required(),
                Textarea::make('text')->label('Description')->required()->rows(2)->maxLength(400)->columnSpanFull(),
            ])
            ->columns(2)
            ->reorderable()
            ->collapsible()
            ->collapsed()
            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
            ->addActionLabel('Add a step')
            ->columnSpanFull();
    }

    protected static function founderFields(): array
    {
        return [
            TextInput::make('content.founder_name')->label('Founder Name')->required()->maxLength(120),
            TextInput::make('content.founder_role')->label('Founder Role')->required()->maxLength(120),
            TextInput::make('content.founder_initials')->label('Initials on the Artwork')->required()->maxLength(4),
            Textarea::make('content.founder_quote')->label('Founder Quote')->required()->rows(2)->maxLength(400)->columnSpanFull(),
        ];
    }
}
