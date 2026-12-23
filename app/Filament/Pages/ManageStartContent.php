<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Website Brief Page.
 */
class ManageStartContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Website Brief Page Content';
    protected static ?string $title = 'Website Brief Page Content';
    protected static ?int $navigationSort = 8;

    protected static string $pageSlug = 'start';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Questionnaire Heading', 'Read by screen readers above the questionnaire.', 'brief'),
            $this->textSection('Next Steps Box', 'The box beside the questionnaire.', 'next'),
        ];
    }
}
