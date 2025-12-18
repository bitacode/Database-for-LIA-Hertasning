<?php

namespace App\Filament\Resources\Registrants\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

class RegistrantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                ->label('Nama Pendaftar')
                ->required(),

                Select::make('level')
                ->label('Jenjang Pendidikan')
                ->options([
                    'SD' => 'SD',
                    'SMP' => 'SMP',
                    'SMA' => 'SMA',
                    'Mahasiswa' => 'Mahasiswa',
                    'Lulus/Karyawan' => 'Lulus/Karyawan'
                ])
                ->required(),

                PhoneInput::make('contact_number')
                ->label('Nomor Telpon/WhatsApp')
                ->required(),

                TextInput::make('email')
                ->email(),

                Select::make('program_id')
                ->relationship('program', 'name')
                ->searchable()
                ->preload()
                ->required(),

                DatePicker::make('registration_date')
                ->label('Tanggal Registrasi')
                ->required()
            ]);
    }
}
