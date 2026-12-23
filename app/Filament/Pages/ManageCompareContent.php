<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Compare Page.
 */
class ManageCompareContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;
    protected static ?string $navigationLabel = 'Compare Page Content';
    protected static ?string $title = 'Compare Page Content';
    protected static ?int $navigationSort = 6;

    protected static string $pageSlug = 'compare';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Comparison Table', 'Website builders and FAST WEBS, side by side.', 'table', lead: true, extra: [
                static::itemsField('rows', 'Rows', [
                    TextInput::make('topic')->label('Topic')->required()->maxLength(80)->columnSpanFull(),
                    TextInput::make('builder')->label('Website builder')->required()->maxLength(120),
                    TextInput::make('us')->label('FAST WEBS')->required()->maxLength(120),
                ], 'topic'),
            ]),
            $this->textSection('Which One Fits', 'Who each option suits.', 'fit', accent: true, extra: [
                static::text('builder_fit_title', 'Builder column title'),
                static::text('us_fit_title', 'FAST WEBS column title'),
                static::listField('builder_fit', 'A builder fits if'),
                static::listField('us_fit', 'FAST WEBS fits if'),
            ]),
            $this->textSection('FAQ Section', 'Heading beside the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
            $this->ctaSection(),
        ];
    }
}
