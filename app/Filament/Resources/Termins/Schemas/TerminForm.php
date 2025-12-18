<?php

namespace App\Filament\Resources\Termins\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class TerminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('name')
                ->label('Nama')
                ->options([
                    'Q1' => 'Q1',
                    'Q2' => 'Q2',
                    'Q3' => 'Q3',
                    'Q4' => 'Q4',
                ])
                ->required()
                ->searchable(),

                Select::make('status')
                ->options([
                    true => 'On-going',
                    false => 'End'
                ])
                ->required()
                ->searchable(),

                DatePicker::make('start')
                ->label('Tanggal Mulai')
                ->required(),

                DatePicker::make('end')
                ->label('Tanggal Berakhir')
                ->required()
            ]);
    }
}
