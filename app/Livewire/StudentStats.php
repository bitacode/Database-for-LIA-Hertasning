<?php

namespace App\Livewire;

use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudentStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $active = Student::where('status', 1)->count();

        return [
            Stat::make('Total', Student::count())
            ->description('registrasi ulang')
            ->descriptionIcon('heroicon-o-newspaper')
            ->color('primary'),

            Stat::make('Siswa Aktif', $active)
            ->description('keseluruhan')
            ->descriptionIcon('heroicon-o-check-badge')
            ->color('primary'),
        ];
    }
}
