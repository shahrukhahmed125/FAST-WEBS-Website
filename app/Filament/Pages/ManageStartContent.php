<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Brief page (generated
 * from the page's sections; edit freely).
 */
class ManageStartContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Brief Page Content';
    protected static ?string $title = 'Brief Page Content';
    protected static ?int $navigationSort = 7;

    protected static string $pageSlug = 'start';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Brief Form Section', 'The heading read out by screen readers for the brief form.', 'brief', false, false, false, false),
            $this->textSection('What Happens Next Section', 'The steps beside the brief form.', 'next', false, false, false, false),
        ];
    }
}
