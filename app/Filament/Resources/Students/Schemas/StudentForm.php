<?php

namespace App\Filament\Resources\Students\Schemas;

use App\Models\Registrant;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Set;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('registrant_id')
                ->relationship('registrant', 'name')
                ->searchable()
                ->preload()
                ->required()
                ->live()
                ->afterStateUpdated(function ($state, Set $set) {
                    $registrant = Registrant::find($state);

                    if (! $registrant) {
                        $set('program_id', null);
                        return;
                    }

                    $set('program_id', $registrant->program_id);
                }),

                Select::make('program_id')
                ->relationship('program', 'name')
                ->preload()
                ->required()
                ->live(),

                Select::make('level_id')
                ->relationship(
                    name: 'level',
                    titleAttribute: 'name',
                    modifyQueryUsing: function ($query, callable $get) {
                        $programId = $get('program_id');

                        if ($programId) {
                            $query->where('program_id', $programId);
                        }
                    }
                ),

                Select::make('status')
                ->options([
                    true => 'Aktif',
                    false => 'Nonaktif'
                ])
                ->required()

            ]);
    }
}
