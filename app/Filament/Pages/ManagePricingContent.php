<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Pricing page (generated
 * from the page's sections; edit freely).
 */
class ManagePricingContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    protected static ?string $navigationLabel = 'Pricing Page Content';
    protected static ?string $title = 'Pricing Page Content';
    protected static ?int $navigationSort = 3;

    protected static string $pageSlug = 'pricing';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Plan Section', 'The Luxury Website price card.', 'plan', false, false, false, false),
            $this->textSection('Price Facts Section', 'Every number, up front.', 'facts', false, true, false, false),
            $this->textSection('Other Services Section', 'Cards for the other services. Their prices come from Services.', 'addons', true, true, false, false),
            $this->textSection('What It Replaces Section', 'The stack of bills the plan replaces.', 'stack', false, true, false, false),
            $this->textSection('Online Store Section', 'The online store pricing slider.', 'store', false, true, false, false),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', false, true, false, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', false, true, false, false),
        ];
    }
}
