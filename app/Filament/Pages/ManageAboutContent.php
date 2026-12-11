<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's About page (generated
 * from the page's sections; edit freely).
 */
class ManageAboutContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static ?string $navigationLabel = 'About Page Content';
    protected static ?string $title = 'About Page Content';
    protected static ?int $navigationSort = 6;

    protected static string $pageSlug = 'about';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Why We Exist Section', 'The opening story.', 'manifesto', false, false, false, false),
            $this->textSection('Founder Section', 'The founder introduction.', 'founder', false, true, false, false),
            $this->textSection('Values Section', 'What the team holds itself to.', 'values', false, false, false, false),
            $this->textSection('Studio Section', 'The production studio and worldwide clients.', 'studio', true, true, false, false),
            $this->textSection('Promises Section', 'The numbers FAST WEBS stands behind.', 'promises', false, false, false, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', true, true, false, false),
        ];
    }
}
