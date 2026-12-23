<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Services Page.
 */
class ManageServicesContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static ?string $navigationLabel = 'Services Page Content';
    protected static ?string $title = 'Services Page Content';
    protected static ?int $navigationSort = 3;

    protected static string $pageSlug = 'services';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Website Section', 'The custom website service. Its price and list come from Services.', 'website', accent: true, lead: true),
            $this->textSection('Quoted Services Section', 'SEO, social media and apps. Their text comes from Services.', 'quoted', accent: true, lead: true),
            $this->textSection('Online Store Note', 'The short note about online stores.', 'stores', extra: [
                static::area('stores_text', 'Note'),
            ]),
            $this->textSection('FAQ Section', 'Heading beside the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
            $this->ctaSection(),
        ];
    }
}
