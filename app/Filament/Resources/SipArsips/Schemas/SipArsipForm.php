<?php

namespace App\Filament\Resources\SipArsips\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SipArsipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_pengajuan')
                    ->numeric(),
                TextInput::make('nomor_sip'),
                TextInput::make('file_pdf'),
            ]);
    }
}
