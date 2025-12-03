<?php

namespace App\Filament\Resources\Pegawais\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PegawaiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nip')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                Textarea::make('jabatan')
                    ->columnSpanFull(),
                Textarea::make('tempat_tugas')
                    ->columnSpanFull(),
            ]);
    }
}
