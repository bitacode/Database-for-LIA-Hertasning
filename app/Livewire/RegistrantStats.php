<?php

namespace App\Livewire;

use App\Models\Registrant;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RegistrantStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pendaftar', Registrant::count())
            ->description('keseluruhan')
            ->descriptionIcon('heroicon-o-user-group')
            ->color('primary'),
        ];
    }
}
