<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\Volunteer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Tasks', Task::count())
                ->description('Jumlah semua task volunteer')
                ->color('primary'),

            Stat::make('Total Volunteers', Volunteer::count())
                ->description('Jumlah semua volunteer')
                ->color('success'),

            Stat::make('Open Tasks', Task::where('status', 'open')->count())
                ->description('Task yang masih dibuka')
                ->color('warning'),
        ];
    }
}