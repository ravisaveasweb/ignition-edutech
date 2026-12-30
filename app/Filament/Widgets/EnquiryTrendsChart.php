<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class EnquiryTrendsChart extends ChartWidget
{
    protected static ?int $sort = 21;

    protected ?string $heading = 'Enquiry Trends';

    protected ?string $description = 'Student enquiries received over the last 7 days';

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 1,
    ];

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $startDate = now()->subDays(6)->startOfDay();

        $enquiries = Enquiry::query()
            ->selectRaw('DATE(created_at) as enquiry_date, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, now()->endOfDay()])
            ->groupBy('enquiry_date')
            ->pluck('total', 'enquiry_date');

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->toDateString();

            $labels[] = $date->format('D');
            $data[] = (int) ($enquiries[$key] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $data,
                    'borderColor' => '#eb933a',
                    'backgroundColor' => 'rgba(235, 147, 58, 0.15)',
                    'fill' => true,
                    'tension' => 0.4,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => '#eb933a',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
