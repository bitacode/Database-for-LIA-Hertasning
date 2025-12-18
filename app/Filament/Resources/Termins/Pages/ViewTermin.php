<?php

namespace App\Filament\Resources\Termins\Pages;

use App\Filament\Resources\Termins\TerminResource;
use App\Livewire\TerminStudentStats;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTermin extends ViewRecord
{
    protected static string $resource = TerminResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            TerminStudentStats::make([
                'record' => $this->record,
            ]),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
