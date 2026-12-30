<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnquiryStatsOverview extends StatsOverviewWidget
{

    protected static ?int $sort = 11;
   
protected function getStats(): array
{
    $total = Enquiry::count();

    $today = Enquiry::whereDate('created_at', today())->count();

    $thisMonth = Enquiry::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->count();

    return [
        Stat::make('Total Enquiries', number_format($total))
            ->description('All student enquiries')
            ->descriptionIcon('heroicon-m-users')
            ->color('primary'),

        Stat::make("Today's Enquiries", number_format($today))
            ->description('Received today')
            ->descriptionIcon('heroicon-m-calendar-days')
            ->color('success'),

        Stat::make('This Month', number_format($thisMonth))
            ->description('Enquiries received this month')
            ->descriptionIcon('heroicon-m-chart-bar')
            ->color('warning'),
    ];
}

}
