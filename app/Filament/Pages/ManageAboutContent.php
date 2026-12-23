<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's About Page.
 */
class ManageAboutContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static ?string $navigationLabel = 'About Page Content';
    protected static ?string $title = 'About Page Content';
    protected static ?int $navigationSort = 7;

    protected static string $pageSlug = 'about';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Story Section', 'Why FAST WEBS exists.', 'story', accent: true, extra: [
                static::area('story_text', 'Story', 900),
            ]),
            $this->textSection('Team Model Section', 'How each team works.', 'model', lead: true, extra: [
                static::itemsField('model_items', 'Items', [
                    TextInput::make('title')->label('Title')->required()->maxLength(80),
                    Textarea::make('text')->label('Text')->required()->rows(2)->maxLength(300)->columnSpanFull(),
                ]),
            ]),
            $this->textSection('Promises Section', 'What we promise.', 'promise', accent: true, extra: [
                static::itemsField('promises', 'Promises', [
                    TextInput::make('title')->label('Title')->required()->maxLength(80),
                    Textarea::make('text')->label('Text')->required()->rows(2)->maxLength(300)->columnSpanFull(),
                ]),
            ]),
            $this->ctaSection(),
        ];
    }
}
