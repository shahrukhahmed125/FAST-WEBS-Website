<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's 404 page (generated
 * from the page's sections; edit freely).
 */
class ManageNotFoundContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;
    protected static ?string $navigationLabel = '404 Page Content';
    protected static ?string $title = '404 Page Content';
    protected static ?int $navigationSort = 12;

    protected static string $pageSlug = 'not-found';

    protected function contentSections(): array
    {
        return [

        ];
    }
}
