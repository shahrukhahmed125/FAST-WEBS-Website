<?php

namespace App\Filament\Resources\Inquiries;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewInquiry extends ViewRecord
{
    protected static string $resource = InquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadBrief')
                ->label('Download for Claude')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->visible(fn () => $this->record->hasBrief())
                ->action(fn () => response()->streamDownload(
                    function () { echo $this->record->briefMarkdown(); },
                    $this->record->briefFilename(),
                    ['Content-Type' => 'text/markdown; charset=UTF-8'],
                )),
            Action::make('reply')
                ->label('Reply by email')
                ->icon(Heroicon::OutlinedEnvelope)
                ->url(fn () => 'mailto:' . $this->record->email . '?subject=' . rawurlencode('Re: your FAST WEBS request')),
            Action::make('whatsapp')
                ->label('WhatsApp')
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->color('success')
                ->url(fn () => 'https://wa.me/' . preg_replace('/\D+/', '', (string) $this->record->phone))
                ->openUrlInNewTab()
                ->visible(fn () => strlen(preg_replace('/\D+/', '', (string) $this->record->phone)) >= 7),
            EditAction::make()->label('Update status and notes')->color('gray'),
            DeleteAction::make(),
        ];
    }
}
