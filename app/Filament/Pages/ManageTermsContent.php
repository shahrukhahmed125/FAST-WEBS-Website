<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Terms page (generated
 * from the page's sections; edit freely).
 */
class ManageTermsContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    protected static ?string $navigationLabel = 'Terms Page Content';
    protected static ?string $title = 'Terms Page Content';
    protected static ?int $navigationSort = 10;

    protected static string $pageSlug = 'terms';

    protected function contentSections(): array
    {
        return [

        ];
    }
}
