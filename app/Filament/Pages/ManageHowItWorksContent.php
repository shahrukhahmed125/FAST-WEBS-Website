<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's How It Works Page.
 */
class ManageHowItWorksContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;
    protected static ?string $navigationLabel = 'How It Works Page Content';
    protected static ?string $title = 'How It Works Page Content';
    protected static ?int $navigationSort = 5;

    protected static string $pageSlug = 'how-it-works';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Steps Section', 'The steps from first call to monthly care.', 'steps', extra: [
                static::itemsField('steps', 'Steps', [
                    TextInput::make('time')->label('When')->required()->maxLength(40),
                    TextInput::make('title')->label('Title')->required()->maxLength(80),
                    Textarea::make('text')->label('Text')->required()->rows(2)->maxLength(300)->columnSpanFull(),
                ]),
            ]),
            $this->textSection('What We Need Section', 'What the client prepares.', 'need', accent: true, lead: true, extra: [
                static::listField('need_items', 'Items'),
                static::area('need_note', 'Note under the list'),
            ]),
            $this->textSection('After Launch Section', 'What the monthly plan covers.', 'after', accent: true, lead: true, extra: [
                static::itemsField('after_items', 'Items', [
                    TextInput::make('title')->label('Title')->required()->maxLength(80),
                    Textarea::make('text')->label('Text')->required()->rows(2)->maxLength(300)->columnSpanFull(),
                ]),
            ]),
            $this->textSection('Capacity Note', 'Two new builds a day.', 'capacity', extra: [
                static::area('capacity_text', 'Text'),
            ]),
            $this->textSection('FAQ Section', 'Heading beside the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
            $this->ctaSection(),
        ];
    }
}
