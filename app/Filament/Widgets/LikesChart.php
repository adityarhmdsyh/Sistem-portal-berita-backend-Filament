<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\Like;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;


class LikesChart extends ChartWidget
{
    protected static ?string $heading = 'Jumlah Post & Like per Tahun';
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = '1/2';


    protected function getFilters(): ?array
{
    $minYear = Post::min(DB::raw('YEAR(created_at)'));
    $maxYear = Post::max(DB::raw('YEAR(created_at)'));

    if (!$minYear || !$maxYear) {
        $year = now()->year;
        return [$year => (string) $year];
    }

    return collect(range($minYear, $maxYear))
        ->mapWithKeys(fn ($year) => [
            $year => (string) $year
        ])
        ->toArray();
}


    /**
     * Data chart
     */
    protected function getData(): array
    {
        // Tahun terpilih (default: tahun sekarang)
        $year = $this->filter ?? now()->year;

        // ==========================
        // Query Post per bulan
        // ==========================
        $posts = Post::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // ==========================
        // Query Like per bulan
        // ==========================
        $likes = Like::whereYear('created_at', $year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // ==========================
        // Return ke Chart
        // ==========================
        return [
            'labels' => [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
            ],
            'datasets' => [
                [
                    'label' => 'Jumlah Post',
                    'data' => $this->mapMonthlyData($posts),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.2)',
                    'fill'=> true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Jumlah Like',
                    'data' => $this->mapMonthlyData($likes),
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34,197,94,0.2)',
                    'fill'=> true,
                    'tension' => 0.4,
                ],
            ],
        ];
    }

    /**
     * Tipe chart
     */
    protected function getType(): string
    {
        return 'line';
    }

    /**
     * Helper untuk mapping data 1–12 bulan
     */
    private function mapMonthlyData(array $data): array
    {
        return collect(range(1, 12))
            ->map(fn ($month) => $data[$month] ?? 0)
            ->toArray();
    }
}
