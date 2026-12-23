<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Service;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $new = Inquiry::where('status', 'new')->count();
        $thisMonth = Inquiry::where('created_at', '>=', now()->startOfMonth())->count();
        $won = Inquiry::where('status', 'won')->count();
        $total = Inquiry::count();

        // Inquiries per day over the last two weeks, for the sparkline.
        $daily = collect(range(13, 0))
            ->map(fn (int $daysAgo) => Inquiry::whereDate('created_at', now()->subDays($daysAgo)->toDateString())->count())
            ->all();

        return [
            Stat::make('New inquiries', $new)
                ->description($new === 1 ? 'Waiting for a reply' : 'Waiting for replies')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($new > 0 ? 'warning' : 'success'),
            Stat::make('This month', $thisMonth)
                ->description('Inquiries since the 1st')
                ->chart($daily)
                ->color('primary'),
            Stat::make('Won', $won)
                ->description($total ? round($won / $total * 100) . '% of all inquiries' : 'No inquiries yet')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('success'),
            Stat::make('Live services', Service::where('is_active', true)->count())
                ->description('Shown on the website')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('gray'),
        ];
    }
}
