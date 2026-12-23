<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions as SchemaActions;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;
    protected static string|UnitEnum|null $navigationGroup = 'Settings';
    protected static ?string $navigationLabel = 'Site settings';
    protected static ?string $title = 'Site settings';
    protected static ?int $navigationSort = 1;
    protected string $view = 'filament.pages.manage-form';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([
                    Section::make('Company')
                        ->schema([
                            TextInput::make('company_name')->required()->maxLength(255),
                            TextInput::make('site_url')->label('Website address')->url()->required()->maxLength(255),
                            FileUpload::make('logo')
                                ->image()
                                ->disk('public')
                                ->directory('branding')
                                ->visibility('public')
                                ->helperText('Shown in the menu and footer. Leave empty to use the current FAST WEBS logo.'),
                            Textarea::make('footer_text')->label('Footer description')->rows(3)->maxLength(500),
                        ])
                        ->columns(2)
                        ->columnSpanFull(),

                    Section::make('Contact details')
                        ->description('Leave the numbers empty until they are ready. The call and WhatsApp buttons appear on the website as soon as a number is saved.')
                        ->schema([
                            TextInput::make('phone')
                                ->label('Phone number for calls')
                                ->helperText('International format with the country code, for example +1 212 555 0100. Also used for WhatsApp if the WhatsApp number is empty.')
                                ->regex('/^\+?[0-9()\-.\s]{7,30}$/')
                                ->maxLength(40),
                            TextInput::make('whatsapp_number')
                                ->label('WhatsApp number')
                                ->helperText('Only if WhatsApp uses a different number from calls.')
                                ->regex('/^\+?[0-9()\-.\s]{7,30}$/')
                                ->maxLength(40),
                            TextInput::make('email')->label('Public email address')->email()->required()->maxLength(255),
                            TextInput::make('whatsapp_message')
                                ->label('WhatsApp opening message')
                                ->helperText('Already typed in when a visitor taps the WhatsApp button.')
                                ->maxLength(255)
                                ->columnSpanFull(),
                            TextInput::make('notification_email')
                                ->label('Send new inquiries to')
                                ->helperText('Every form on the website is emailed here and saved under Inquiries.')
                                ->email()
                                ->required()
                                ->maxLength(255),
                        ])
                        ->columns(2)
                        ->columnSpanFull(),

                    Section::make('Social sharing and links')
                        ->schema([
                            FileUpload::make('default_og_image')
                                ->label('Default share image')
                                ->image()
                                ->disk('public')
                                ->directory('seo')
                                ->visibility('public')
                                ->helperText('1200 x 630 pixels. Used when a page has no image of its own.'),
                            TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(255),
                            TextInput::make('instagram_url')->label('Instagram')->url()->maxLength(255),
                            TextInput::make('linkedin_url')->label('LinkedIn')->url()->maxLength(255),
                        ])
                        ->columns(2)
                        ->columnSpanFull(),
                ])
                    ->livewireSubmitHandler('save')
                    ->footer([
                        SchemaActions::make([
                            Action::make('save')->label('Save settings')->submit('save')->keyBindings(['mod+s']),
                        ]),
                    ]),
            ])
            ->record(SiteSetting::current())
            ->statePath('data');
    }

    public function save(): void
    {
        SiteSetting::current()->update($this->form->getState());

        Notification::make()->success()->title('Settings saved')->send();
    }
}
