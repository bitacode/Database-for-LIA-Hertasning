<?php

namespace App\Livewire;

use App\Models\Termin;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TerminStudentStats extends StatsOverviewWidget
{
    public ?Termin $record = null;

    protected function getStats(): array
    {
        if (!$this->record) {
            return [];
        }

        return [
            Stat::make('Total Siswa', $this->record->student_termins->count())
            ->description('pada termin ini')
            ->descriptionIcon('heroicon-m-academic-cap')
            ->color('primary'),
        ];
    }
}
