<?php

namespace App\Filament\Widgets;

use App\Models\SocialStat;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SocialStatsChart extends ChartWidget
{
    protected static ?string $heading = 'Analytics Per Platform (Pro Version)';
    protected int|string|array $columnSpan = 'full';

    public ?string $filter = null;

    // ✅ Dropdown Tahun
    protected function getFilters(): ?array
    {
        return SocialStat::selectRaw("strftime('%Y', date) as year")
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year', 'year')
            ->toArray();
    }

    protected function getData(): array
    {
        $selectedYear = $this->filter ?? date('Y');

        $data = SocialStat::join('social_accounts', 'social_accounts.id', '=', 'social_stats.social_account_id')
            ->select(
                DB::raw("strftime('%m', social_stats.date) as month"),
                'social_accounts.platform',
                DB::raw("SUM(social_stats.followers) as followers"),
                DB::raw("SUM(social_stats.likes + social_stats.comments + social_stats.shares) as engagement")
            )
            ->whereRaw("strftime('%Y', social_stats.date) = ?", [$selectedYear])
            ->groupBy('month', 'social_accounts.platform')
            ->orderBy('month')
            ->get();

        $platforms = $data->pluck('platform')->unique();
        $months = collect(range(1, 12))->map(fn($m) => str_pad($m, 2, '0', STR_PAD_LEFT));

        $datasets = [];

        foreach ($platforms as $platform) {

            $platformData = $data->where('platform', $platform);

            $color = match($platform) {
                'instagram' => '#E1306C',
                'facebook' => '#1877F2',
                'tiktok' => '#000000',
                'twitter' => '#010757',
                default => '#6366F1'
            };

            // Followers (Line)
            $datasets[] = [
                'label' => ucfirst($platform) . ' Followers',
                'data' => $months->map(fn ($month) =>
                    optional($platformData->where('month', $month)->first())->followers ?? 0
                ),
                'borderColor' => $color,
                'backgroundColor' => $color,
                'type' => 'line',
                'tension' => 0.4,
                'pointRadius' => 6,
                'pointHoverRadius' => 8,
                'pointBackgroundColor' => '#ffffff',
                'pointBorderColor' => $color,
                'pointBorderWidth' => 3,
                'fill' => false,
            ];

            // Engagement (Bar)
            $datasets[] = [
                'label' => ucfirst($platform) . ' Engagement',
                'data' => $months->map(fn ($month) =>
                    optional($platformData->where('month', $month)->first())->engagement ?? 0
                ),
                'backgroundColor' => $color,
                'borderRadius' => 8,
                'type' => 'bar',
            ];
        }

        return [
            'datasets' => $datasets,
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}