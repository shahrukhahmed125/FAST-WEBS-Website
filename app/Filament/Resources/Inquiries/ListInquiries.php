<?php

namespace App\Filament\Resources\Inquiries;

use App\Models\Inquiry;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListInquiries extends ListRecords
{
    protected static string $resource = InquiryResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'new' => Tab::make('New')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'new'))
                ->badge(fn () => Inquiry::where('status', 'new')->count() ?: null),
            'open' => Tab::make('In progress')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ['contacted', 'call_booked'])),
            'done' => Tab::make('Won or closed')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ['won', 'closed'])),
        ];
    }
}
