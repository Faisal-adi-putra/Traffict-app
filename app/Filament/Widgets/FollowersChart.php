<?php

namespace App\Filament\Widgets;

use App\Models\SocialStat;
use Filament\Widgets\ChartWidget;

class FollowersComparisonChart extends ChartWidget
{
    protected static ?string $heading = 'Followers Comparison';

    protected function getData(): array
    {
        $stats = SocialStat::with('account')->get();

        $grouped = $stats->groupBy('social_account_id');

        $labels = [];
        $data = [];

        foreach ($grouped as $accountId => $items) {
            $labels[] = $items->first()->account->name ?? 'Unknown';
            $data[] = $items->sum('followers');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Followers',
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