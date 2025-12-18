<?php

namespace App\Filament\Resources\Registrants\Pages;

use App\Livewire\RegistrantStats;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Registrants\RegistrantResource;

class ListRegistrants extends ListRecords
{
    protected static string $resource = RegistrantResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            RegistrantStats::make(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
