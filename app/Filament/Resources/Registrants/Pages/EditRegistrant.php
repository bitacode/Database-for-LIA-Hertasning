<?php

namespace App\Filament\Resources\Registrants\Pages;

use App\Filament\Resources\Registrants\RegistrantResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRegistrant extends EditRecord
{
    protected static string $resource = RegistrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
