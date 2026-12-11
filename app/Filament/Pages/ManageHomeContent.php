<?php

namespace App\Filament\Pages;

use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Home page (generated
 * from the page's sections; edit freely).
 */
class ManageHomeContent extends ManagePageContent
{

    use Concerns\HomepageLists;
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static ?string $navigationLabel = 'Home Page Content';
    protected static ?string $title = 'Home Page Content';
    protected static ?int $navigationSort = 1;

    protected static string $pageSlug = 'home';

    protected function contentSections(): array
    {
        return [
            $this->textSection('The Problem Section', 'Agency vs website builder vs FAST WEBS, with the money-or-time map.', 'trap', true, true, true, false),
            $this->textSection('The Offer Section', 'The $50 price card and the list of everything included.', 'offer', true, false, true, false, [self::offerFeatures()]),
            $this->textSection('Under the Surface Section', 'The lens over the concept hotel website.', 'xray', true, true, true, false),
            $this->textSection('The Math Section', 'Builder bills that climb with every feature, beside our flat $50.', 'math', true, true, true, false),
            $this->textSection('Process Section', 'The horizontal 48-hour timeline.', 'pan', true, false, true, false, [self::processSteps()]),
            $this->textSection('Concept Designs Section', 'The industry tabs with concept website designs.', 'work', true, true, true, false),
            $this->textSection('Custom vs Template Section', 'The drag slider comparing a custom design with a template.', 'ba', true, false, true, false),
            $this->textSection('After Launch Section', 'The WhatsApp chat example and the list of edits.', 'team', true, true, true, false),
            $this->textSection('Worldwide Section', 'The world clocks.', 'global', true, true, true, false),
            $this->textSection('Zero Risk Section', 'No setup fee, no contract, cancel anytime, ownership.', 'risk', true, false, true, false),
            $this->textSection('Online Stores Section', 'Store pricing and the product slider.', 'store', true, true, true, false),
            $this->textSection('More Services Section', 'The stacked cards for the other services.', 'addons', true, true, true, false),
            $this->textSection('Founder Section', 'The founder artwork, quote and signature.', 'founder', true, false, true, false, self::founderFields()),
            $this->textSection('FAQ Section Intro', 'Header text beside the FAQ list. The questions are under FAQs.', 'faq', true, true, true, false),
            $this->textSection('CTA Section', 'The call to action band at the bottom of the page.', 'cta', false, true, false, false),
        ];
    }
}
