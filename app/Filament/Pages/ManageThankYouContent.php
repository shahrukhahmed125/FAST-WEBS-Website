<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Thank You Page.
 */
class ManageThankYouContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;
    protected static ?string $navigationLabel = 'Thank You Page Content';
    protected static ?string $title = 'Thank You Page Content';
    protected static ?int $navigationSort = 12;

    protected static string $pageSlug = 'thank-you';

    protected function contentSections(): array
    {
        return [];
    }
}
