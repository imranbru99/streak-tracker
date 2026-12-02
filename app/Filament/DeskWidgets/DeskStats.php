<?php

namespace App\Filament\DeskWidgets;

use App\Models\Streak;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Streaks', (string) Streak::query()->count())
                ->description('Streakmark records')
                ->color('primary'),
        ];
    }
}
