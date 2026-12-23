<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Not Found Page.
 */
class ManageNotFoundContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;
    protected static ?string $navigationLabel = 'Not Found Page Content';
    protected static ?string $title = 'Not Found Page Content';
    protected static ?int $navigationSort = 13;

    protected static string $pageSlug = 'not-found';

    protected function contentSections(): array
    {
        return [];
    }
}
