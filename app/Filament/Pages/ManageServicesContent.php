<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Services page (generated
 * from the page's sections; edit freely).
 */
class ManageServicesContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static ?string $navigationLabel = 'Services Page Content';
    protected static ?string $title = 'Services Page Content';
    protected static ?int $navigationSort = 2;

    protected static string $pageSlug = 'services';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Services Grid Intro', 'Header text above the service cards. Each card, price and section heading is edited under Services.', 'lineup', false, true, false, false),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', false, true, false, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', true, true, false, false),
        ];
    }
}
