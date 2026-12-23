<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Work Page.
 */
class ManageWorkContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;
    protected static ?string $navigationLabel = 'Work Page Content';
    protected static ?string $title = 'Work Page Content';
    protected static ?int $navigationSort = 2;

    protected static string $pageSlug = 'work';

    protected function contentSections(): array
    {
        return [
            $this->ctaSection(),
        ];
    }
}
