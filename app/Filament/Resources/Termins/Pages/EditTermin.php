<?php

namespace App\Filament\Resources\Termins\Pages;

use App\Filament\Resources\Termins\TerminResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTermin extends EditRecord
{
    protected static string $resource = TerminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
