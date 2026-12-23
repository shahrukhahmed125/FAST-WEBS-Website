<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;

/**
 * Content of the website's Pricing Page.
 */
class ManagePricingContent extends ManagePageContent
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    protected static ?string $navigationLabel = 'Pricing Page Content';
    protected static ?string $title = 'Pricing Page Content';
    protected static ?int $navigationSort = 4;

    protected static string $pageSlug = 'pricing';

    protected function contentSections(): array
    {
        return [
            $this->textSection('Payment Timeline', 'What you pay, and when.', 'plan', accent: true, extra: [
                static::itemsField('pay_steps', 'Payments', [
                    TextInput::make('when')->label('When')->required()->maxLength(40),
                    TextInput::make('amount')->label('Amount')->required()->maxLength(40),
                    TextInput::make('text')->label('What it covers')->required()->maxLength(120)->columnSpanFull(),
                ], 'when'),
            ]),
            $this->textSection('Free Changes List', 'What the monthly plan includes.', 'free', extra: [
                static::listField('free_items', 'Included'),
            ]),
            $this->textSection('Quoted Work List', 'What we quote separately.', 'quoted', extra: [
                static::listField('quoted_items', 'Quoted work'),
                static::area('quoted_text', 'Note under the list'),
            ]),
            $this->textSection('Refund Section', 'The refund promise.', 'refund', accent: true, lead: true),
            $this->ownSection(),
            $this->textSection('Payment Methods', 'The cards and wallets you accept.', 'pay', lead: true),
            $this->textSection('Other Services', 'The quoted services. Their text comes from Services.', 'other', lead: true),
            $this->textSection('FAQ Section', 'Heading beside the questions. The questions are under FAQs.', 'faq', accent: true, lead: true),
            $this->ctaSection(),
        ];
    }
}
