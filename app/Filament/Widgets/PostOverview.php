<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\User;
use App\Models\Like;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostOverview extends BaseWidget
{

    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel', Post::count())
                ->description('Total Artikel Publiash')
                ->color('primary'),
            Stat::make('Total Pembaca', User::where('role','reader')->count())
                ->description('Jumlah Pembaca')
                ->color('success'),
            Stat::make('Total Like', Like::count())
                ->description('Seluruh Like didapatkan')
                ->color('info'),
        ];
    }
}
