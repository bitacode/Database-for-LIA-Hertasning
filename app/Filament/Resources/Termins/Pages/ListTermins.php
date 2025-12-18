<?php

namespace App\Filament\Resources\Termins\Pages;

use App\Filament\Resources\Termins\TerminResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTermins extends ListRecords
{
    protected static string $resource = TerminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
