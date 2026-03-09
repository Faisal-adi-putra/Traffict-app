<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\SocialStat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalFollowers = SocialStat::sum('followers');

        $totalEngagement =
            SocialStat::sum('likes') +
            SocialStat::sum('comments') +
            SocialStat::sum('shares');

        $thisMonth = SocialStat::whereMonth('date', Carbon::now()->month)
            ->sum('followers');

        $lastMonth = SocialStat::whereMonth('date', Carbon::now()->subMonth()->month)
            ->sum('followers');

        $growth = $lastMonth > 0
            ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 2)
            : 0;

        return [

            Stat::make('Total Followers', $totalFollowers)
                ->color('success')
                ->description('Semua akun')
                ->extraAttributes([
                    'class' => 'bg-blue-600 text-white rounded-xl p-6 shadow-lg'
                ]),

            Stat::make('Total Engagement', $totalEngagement)
                ->color('primary')
                ->description('Like + Comment + Share')
                ->extraAttributes([
                    'class' => 'bg-orange-500 text-white rounded-xl p-6 shadow-lg'
                ]),

            Stat::make('Growth Bulan Ini', $growth . '%')
                ->color($growth >= 0 ? 'success' : 'danger')
                ->description('Perbandingan bulan lalu')
                ->extraAttributes([
                    'class' => 'bg-green-600 text-white rounded-xl p-6 shadow-lg'
                ]),
        ];
    }
}