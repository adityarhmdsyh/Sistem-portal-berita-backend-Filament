<?php

namespace App\Filament\Widgets;

use App\Models\Comment;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class CommentUsers extends ChartWidget
{
    protected static ?string $heading = 'Komentar Per Bulan';
    protected int|string|array $columnSpan = '1/2';
    protected static ?int $sort = 3;

    /**
     * 🔽 Filter Tahun
     */
    protected function getFilters(): ?array
    {
        return Comment::query()
            ->selectRaw('YEAR(created_at) as year')
            ->groupBy('year')
            ->orderByDesc('year')
            ->pluck('year', 'year')
            ->toArray();
    }

    /**
     * 📊 Data Chart
     */
    protected function getData(): array
    {
        $year = $this->filter ?? now()->year;

        $monthLabels = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
            'Des',
        ];

        // Ambil data mentah: month => total
        $rawData = Comment::query()
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $values = [];

        // 🔥 PASTI 12 BULAN
        for ($month = 1; $month <= 12; $month++) {
            $values[] = $rawData[$month] ?? 0;
        }

        return [
            'labels' => $monthLabels,
            'datasets' => [
                [
                    'label' => "Jumlah Komentar Tahun {$year}",
                    'data' => $values,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59,130,246,0.2)',
                    'borderWidth' => 2,
                    'tension' => 0.4,
                    'fill' => true,
                ],
            ],
        ];
    }


    protected function getType(): string
    {
        return 'line';
    }
}
