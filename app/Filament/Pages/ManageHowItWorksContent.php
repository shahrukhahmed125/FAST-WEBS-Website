<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's How It Works page (generated
 * from the page's sections; edit freely).
 */
class ManageHowItWorksContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;
    protected static ?string $navigationLabel = 'How It Works Page Content';
    protected static ?string $title = 'How It Works Page Content';
    protected static ?int $navigationSort = 5;

    protected static string $pageSlug = 'how-it-works';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Timeline Section', 'Every step from the free call to launch.', 'journey', false, false, false, false),
            $this->textSection('What We Need Section', 'The checklist for the brief.', 'needs', false, true, false, false),
            $this->textSection('After Launch Section', 'How edits work after launch.', 'after', true, true, false, false),
            $this->textSection('Ownership Section', 'Domains and ownership.', 'own', true, false, false, false),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', false, true, false, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', true, true, false, false),
        ];
    }
}
