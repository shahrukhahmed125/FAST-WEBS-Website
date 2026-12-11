<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Thank You page (generated
 * from the page's sections; edit freely).
 */
class ManageThankYouContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCheckBadge;
    protected static ?string $navigationLabel = 'Thank You Page Content';
    protected static ?string $title = 'Thank You Page Content';
    protected static ?int $navigationSort = 11;

    protected static string $pageSlug = 'thank-you';

    protected function contentSections(): array
    {
        return [

        ];
    }
}
