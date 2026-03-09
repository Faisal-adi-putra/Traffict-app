<?php

namespace App\Filament\Widgets;

use App\Models\SocialStat;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SocialGrowthOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $latest = SocialStat::latest('date')->first();

        $growth = $latest?->growth ?? 0;
        $percentage = $latest?->growth_percentage ?? 0;

        return [
            Stat::make('Pertumbuhan Followers', $growth)
                ->description($percentage . '% dari kemarin')
                ->descriptionIcon(
                    $growth >= 0
                        ? 'heroicon-m-arrow-trending-up'
                        : 'heroicon-m-arrow-trending-down'
                )
                ->color($growth >= 0 ? 'success' : 'danger'),
        ];
    }
}