<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Terms Page.
 */
class ManageTermsContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static ?string $navigationLabel = 'Terms Page Content';
    protected static ?string $title = 'Terms Page Content';
    protected static ?int $navigationSort = 11;

    protected static string $pageSlug = 'terms';

    protected function contentSections(): array
    {
        return [];
    }
}
