<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Home Page, section by section, top to bottom.
 */
class ManageHomeContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static ?string $navigationLabel = 'Home Page Content';
    protected static ?string $title = 'Home Page Content';
    protected static ?int $navigationSort = 1;

    protected static string $pageSlug = 'home';

    protected function contentSections(): array
    {
        $title = fn () => TextInput::make('title')->label('Title')->required()->maxLength(80);
        $text = fn () => Textarea::make('text')->label('Text')->required()->rows(2)->maxLength(300)->columnSpanFull();

        return [
            Section::make('Hero Extras')
                ->description('The status pill above the headline and the line under the watch. The go-live day is added after the line automatically.')
                ->collapsible()
                ->schema([
                    static::text('status_text', 'Status pill', 60),
                    static::area('watch_caption', 'Line under the watch', 200),
                ]),
            Section::make('Recently Launched')
                ->description('The list of websites under the hero. The websites come from Our Work.')
                ->collapsible()
                ->schema([
                    static::text('launched_title', 'Label', 60),
                    static::text('launched_lead', 'Line beside the label', 160),
                ]),
            Section::make('Statement')
                ->description('The large lines that light up as visitors scroll. Lines 3 and 4 show in blue.')
                ->collapsible()
                ->schema([static::listField('problem_lines', 'Lines')]),
            $this->textSection('Three Ways', 'Doing it yourself, an agency, and FAST WEBS. The last row is highlighted.', 'ways', accent: true, extra: [
                static::itemsField('ways_rows', 'Rows', [
                    TextInput::make('name')->label('Option')->required()->maxLength(60),
                    TextInput::make('time')->label('Time')->required()->maxLength(120),
                    TextInput::make('cost')->label('Cost')->required()->maxLength(120),
                    TextInput::make('after')->label('After launch')->required()->maxLength(120),
                ], 'name'),
            ]),
            $this->textSection('What You Are Buying', 'The three panels that stack as visitors scroll: the website, the team, and every change.', 'get', accent: true, extra: [
                static::itemsField('get_items', 'Panels (keep three)', [$title(), $text()]),
                static::text('pm_title', 'Project manager title'),
                static::area('pm_text', 'Project manager text'),
                static::text('dev_title', 'Developer title'),
                static::area('dev_text', 'Developer text'),
                static::text('ratio_number', 'Big number', 6),
                static::area('ratio_text', 'Text beside the big number'),
                static::listField('get_changes', 'Changes listed on the third panel'),
            ]),
            $this->textSection('48-Hour Section', 'The dark section where the watch winds from 0 to 48 hours.', 'clock', accent: true, lead: true, extra: [
                static::itemsField('clock_steps', 'Steps', [
                    TextInput::make('hour')->label('Hour')->required()->maxLength(4),
                    $title(),
                    $text(),
                ]),
            ]),
            $this->textSection('After Launch Chat', 'The example chat. Each button shows the visitor’s request, your project manager’s answer and a stamp.', 'chat', accent: true, lead: true, extra: [
                static::itemsField('changes_items', 'Requests', [
                    TextInput::make('label')->label('Button')->required()->maxLength(60),
                    Textarea::make('ask')->label('Visitor’s message')->required()->rows(2)->maxLength(200)->columnSpanFull(),
                    $text(),
                    Select::make('verdict')->label('Stamp')->required()->options(['Free' => 'Free', 'Quoted' => 'Quoted', 'Not yet' => 'Not yet']),
                ], 'label'),
                static::text('chat_note', 'Note under the chat', 80),
            ]),
            $this->textSection('Why It Works', 'The reasons beside the turning bezel. Four reads best.', 'why', accent: true, extra: [
                static::itemsField('why_items', 'Reasons', [$title(), $text()]),
            ]),
            $this->textSection('Our Work Gallery', 'The sideways gallery. The websites come from Our Work; MoveAssist shows first.', 'work', accent: true, extra: [
                static::listField('case_points', 'Points under the first website'),
            ]),
            $this->textSection('Price Section', 'The $150, $50 a month and $500 path, with the months dial.', 'price', accent: true, lead: true, extra: [
                static::listField('price_items', 'Included every month'),
            ]),
            $this->ownSection(),
            $this->textSection('Your Business', 'Visitors pick a type of business and see the pages we would usually build. Write the pages separated by commas; Home, About and Contact are added automatically.', 'ind', accent: true, lead: true, extra: [
                static::itemsField('ind_items', 'Types of business', [
                    TextInput::make('name')->label('Type of business')->required()->maxLength(60),
                    TextInput::make('pages')->label('Pages, separated by commas')->required()->maxLength(200),
                ], 'name'),
                static::area('ind_note', 'Note under the buttons'),
            ]),
            $this->textSection('Services Section', 'The other services. Their names and text come from Services.', 'services', accent: true, lead: true),
            Section::make('Refund Promise')
                ->description('The band with the $150 seal. The payment line also shows under the months dial.')
                ->collapsible()
                ->schema([
                    static::text('guarantee_title', 'Title'),
                    static::text('guarantee_accent', 'Accent words'),
                    static::area('guarantee_text', 'Text'),
                    static::text('guarantee_pay', 'Payment line'),
                ]),
            $this->textSection('FAQ Section', 'Heading beside the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
            $this->textSection('Call to Action', 'The closing section. The visitor’s go-live day is added after the accent words automatically.', 'cta', accent: true, lead: true),
        ];
    }
}
