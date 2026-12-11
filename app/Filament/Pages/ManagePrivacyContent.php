<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Privacy page (generated
 * from the page's sections; edit freely).
 */
class ManagePrivacyContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;
    protected static ?string $navigationLabel = 'Privacy Page Content';
    protected static ?string $title = 'Privacy Page Content';
    protected static ?int $navigationSort = 9;

    protected static string $pageSlug = 'privacy';

    protected function contentSections(): array
    {
        return [

        ];
    }
}
