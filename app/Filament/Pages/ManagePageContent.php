<?php

namespace App\Filament\Pages;

use App\Models\Page as WebsitePage;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * The content screen for one website page, laid out like every content
 * screen in the admin: Hero Section, the page's own sections, then Search
 * Engine Optimization (SEO) & Social Sharing, and a Save Content button.
 *
 * Each subclass names its page ($pageSlug) and lists its sections.
 *
 * @property-read Schema $form
 */
abstract class ManagePageContent extends Page
{
    protected static string|UnitEnum|null $navigationGroup = 'Website content';
    protected string $view = 'filament.pages.manage-form';

    /** The page's slug in the pages table, for example "services". */
    protected static string $pageSlug;

    public ?array $data = [];

    /** The page-specific sections, between the hero and the SEO section. */
    abstract protected function contentSections(): array;

    public function mount(): void
    {
        $this->form->fill($this->getRecord()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    $this->heroSection(),
                    ...$this->contentSections(),
                    ...$this->bodySection(),
                    $this->seoSection(),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        SchemaActions::make([
                            Action::make('save')
                                ->label('Save Content')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                            Action::make('view')
                                ->label('View Page')
                                ->color('gray')
                                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                                ->url(fn () => $this->getRecord()->url())
                                ->openUrlInNewTab()
                                ->visible(fn () => static::$pageSlug !== 'not-found'),
                        ]),
                    ]),
            ])
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $record = $this->getRecord();

        // Keep any stored content keys that this screen doesn't show.
        $data['content'] = array_merge($record->content ?? [], $data['content'] ?? []);

        $record->fill($data)->save();

        Notification::make()
            ->success()
            ->title(str(static::$navigationLabel)->replace(' Content', '')->append(' content saved successfully')->toString())
            ->send();
    }

    public function getRecord(): WebsitePage
    {
        return WebsitePage::firstOrCreate(
            ['slug' => static::$pageSlug],
            ['name' => str(static::$navigationLabel)->replace(' Page Content', '')->toString(), 'meta_title' => 'FAST WEBS']
        );
    }

    protected function heroSection(): Section
    {
        return Section::make('Hero Section')
            ->description('Top of the page: the main heading, the accent words in the light blue style, and the intro lead.')
            ->schema([
                TextInput::make('hero_title')
                    ->label('Hero Title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('hero_accent')
                    ->label('Hero Accent')
                    ->helperText('Optional. Shown after the title in the accent style.')
                    ->maxLength(255),
                Toggle::make('hero_accent_break')
                    ->label('Start the accent words on a new line'),
                Textarea::make('hero_lead')
                    ->label('Hero Lead')
                    ->rows(2)
                    ->maxLength(600)
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->columnSpanFull();
    }

    /**
     * One page section: its title, optional accent words, optional intro lead
     * and optional numbered label, plus any extra fields for that section.
     */
    protected function textSection(
        string $name,
        string $description,
        string $key,
        bool $accent = false,
        bool $lead = false,
        bool $eyebrow = false,
        bool $leadHtml = false,
        array $extra = [],
    ): Section {
        $fields = [];

        if ($eyebrow) {
            $fields[] = TextInput::make("content.{$key}_eyebrow")
                ->label('Section Label')
                ->helperText('The small label above the title.')
                ->maxLength(60);
        }

        $fields[] = TextInput::make("content.{$key}_title")
            ->label('Section Title')
            ->required()
            ->maxLength(255);

        if ($accent) {
            $fields[] = TextInput::make("content.{$key}_accent")
                ->label('Accent Words')
                ->helperText('Shown after the title in the light blue style.')
                ->maxLength(255);
        }

        if ($lead) {
            $fields[] = Textarea::make("content.{$key}_lead")
                ->label('Section Lead')
                ->rows(2)
                ->maxLength(800)
                ->helperText($leadHtml ? 'Simple HTML such as links is allowed, for example <a href="/start">send your brief</a>.' : null)
                ->columnSpanFull();
        }

        return Section::make($name)
            ->description($description ?: null)
            ->schema([...$fields, ...$extra])
            ->columns(2)
            ->collapsible()
            ->columnSpanFull();
    }

    /** The full text, for pages that have one (Privacy, Terms). */
    protected function bodySection(): array
    {
        if (! in_array(static::$pageSlug, ['privacy', 'terms'], true)) {
            return [];
        }

        return [
            Section::make('Page Content')
                ->description('The full text of the page. Each main heading (H2) is listed in "On this page".')
                ->schema([
                    RichEditor::make('body')
                        ->hiddenLabel()
                        ->required()
                        ->toolbarButtons([
                            ['bold', 'italic', 'link'],
                            ['h2', 'h3'],
                            ['bulletList', 'orderedList'],
                            ['undo', 'redo'],
                        ]),
                ])
                ->columnSpanFull(),
        ];
    }

    /** A plain list of lines, stored as an array of strings. */
    protected static function listField(string $key, string $label, ?string $help = null): Repeater
    {
        return Repeater::make("content.{$key}")
            ->label($label)
            ->helperText($help)
            ->simple(TextInput::make('text')->required()->maxLength(300))
            ->reorderable()
            ->addActionLabel('Add a line')
            ->columnSpanFull();
    }

    /** A list of items with several fields each, such as steps or promises. */
    protected static function itemsField(string $key, string $label, array $fields, string $titleKey = 'title'): Repeater
    {
        return Repeater::make("content.{$key}")
            ->label($label)
            ->schema($fields)
            ->columns(2)
            ->reorderable()
            ->collapsible()
            ->collapsed()
            ->itemLabel(fn (array $state): ?string => $state[$titleKey] ?? null)
            ->addActionLabel('Add an item')
            ->columnSpanFull();
    }

    protected static function text(string $key, string $label, int $max = 255): TextInput
    {
        return TextInput::make("content.{$key}")->label($label)->maxLength($max);
    }

    protected static function area(string $key, string $label, int $max = 600): Textarea
    {
        return Textarea::make("content.{$key}")->label($label)->rows(2)->maxLength($max)->columnSpanFull();
    }

    /** Buying the website for $500 (Home and Pricing). */
    protected function ownSection(): Section
    {
        return $this->textSection('Ownership Section', 'Buying the website outright.', 'own', accent: true, lead: true, extra: [
            static::listField('own_items', 'What the client gets'),
            static::area('own_note', 'Note under the list'),
        ]);
    }

    /** The call to action band at the bottom of most pages. */
    protected function ctaSection(): Section
    {
        return $this->textSection('Call to Action', 'The band at the bottom of the page.', 'cta', accent: true, lead: true);
    }

    protected function seoSection(): Section
    {
        return Section::make('Search Engine Optimization (SEO) & Social Sharing')
            ->description('Manage how this page appears on Google search results and social media cards.')
            ->schema([
                TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Recommended length: 50-60 characters.'),
                TextInput::make('meta_keywords')
                    ->label('Meta Keywords')
                    ->placeholder('custom websites, website design, website in 48 hours')
                    ->maxLength(255),
                Textarea::make('meta_description')
                    ->label('Meta Description')
                    ->rows(3)
                    ->maxLength(500)
                    ->helperText('Recommended length: 150-160 characters.')
                    ->columnSpanFull(),
                TextInput::make('og_title')
                    ->label('Social Share Title (OG / Twitter)')
                    ->maxLength(255)
                    ->helperText('Leave blank to use the Meta Title.'),
                FileUpload::make('og_image')
                    ->label('Social Share Image (OG Image)')
                    ->image()
                    ->disk('public')
                    ->directory('seo')
                    ->visibility('public')
                    ->helperText('Recommended size: 1200x630 pixels. Defaults to the share image in Site settings if blank.'),
                Textarea::make('og_description')
                    ->label('Social Share Description (OG / Twitter)')
                    ->rows(2)
                    ->maxLength(500)
                    ->helperText('Leave blank to use the Meta Description.')
                    ->columnSpanFull(),
            ])
            ->columns(2)
            ->collapsible()
            ->columnSpanFull();
    }
}
