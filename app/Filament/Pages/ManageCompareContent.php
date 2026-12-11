<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Compare page (generated
 * from the page's sections; edit freely).
 */
class ManageCompareContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;
    protected static ?string $navigationLabel = 'Compare Page Content';
    protected static ?string $title = 'Compare Page Content';
    protected static ?int $navigationSort = 4;

    protected static string $pageSlug = 'compare';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Cost Calculator Section', 'The first-year cost calculator.', 'calc', false, true, false, false),
            $this->textSection('Comparison Table Section', 'The full side-by-side table.', 'table', true, true, false, false),
            $this->textSection('One-on-One Section', 'The cards comparing FAST WEBS with each builder.', 'versus', false, true, false, false),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', false, true, false, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', true, true, false, false),
        ];
    }
}
