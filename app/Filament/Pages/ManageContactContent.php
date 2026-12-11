<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Contact page (generated
 * from the page's sections; edit freely).
 */
class ManageContactContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;
    protected static ?string $navigationLabel = 'Contact Page Content';
    protected static ?string $title = 'Contact Page Content';
    protected static ?int $navigationSort = 8;

    protected static string $pageSlug = 'contact';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Contact Channels Section', 'The cards for the form, email and phone.', 'ways', false, false, false, false),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', false, true, false, true),
            $this->formCopySection(),
        ];
    }
}
