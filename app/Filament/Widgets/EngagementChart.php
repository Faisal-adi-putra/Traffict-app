<?php

namespace App\Filament\Widgets;

use App\Models\SocialStat;
use Filament\Widgets\ChartWidget;

class EngagementComparisonChart extends ChartWidget
{
    protected static ?string $heading = 'Engagement Comparison';

    protected function getData(): array
    {
        $stats = SocialStat::with('account')->get();

        $grouped = $stats->groupBy('social_account_id');

        $labels = [];
        $data = [];

        foreach ($grouped as $accountId => $items) {
            $labels[] = $items->first()->account->name ?? 'Unknown';
            $data[] = $items->sum('likes') +
                      $items->sum('comments') +
                      $items->sum('shares');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Engagement',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}