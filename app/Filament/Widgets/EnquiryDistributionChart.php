<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Widgets\ChartWidget;

class EnquiryDistributionChart extends ChartWidget
{
    protected static ?int $sort = 20;

    protected ?string $heading = 'Enquiry Distribution';

    protected ?string $description = 'Breakdown of enquiries by category';

    protected int | string | array $columnSpan = [
        'default' => 'full',
        'xl' => 1,
    ];

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $categories = [
            'Study India',
            'Study Abroad',
            'Counselling',
        ];

        $counts = [];

        foreach ($categories as $category) {
            $counts[] = Enquiry::where('enquiry_type', $category)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Enquiries',
                    'data' => $counts,
                    'backgroundColor' => [
                        '#0a2540',
                        '#eb933a',
                        '#3b82f6',
                    ],
                    'borderWidth' => 0,
                    'hoverOffset' => 8,
                ],
            ],
            'labels' => $categories,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => false,
            'cutout' => '68%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
