<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Contact Page.
 */
class ManageContactContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;
    protected static ?string $navigationLabel = 'Contact Page Content';
    protected static ?string $title = 'Contact Page Content';
    protected static ?int $navigationSort = 9;

    protected static string $pageSlug = 'contact';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Message Form', 'Heading and intro inside the message form.', 'form', lead: true),
            $this->textSection('Next Steps', 'What happens after someone gets in touch.', 'next', extra: [
                static::listField('next_steps', 'Steps'),
            ]),
            $this->textSection('FAQ Section', 'Heading above the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
        ];
    }
}
