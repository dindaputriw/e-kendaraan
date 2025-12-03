<?php

namespace App\Filament\Resources\Kendaraans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

class KendaraanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                 // ======================
                // FOTO KENDARAAN
                // ======================
                FileUpload::make('foto')
                    ->label('Foto Kendaraan')
                    ->directory('kendaraan') // folder penyimpanan
                    ->image()
                    ->imageEditor()
                    ->visibility('public')
                    ->columnSpanFull(),

                TextInput::make('merk'),
                TextInput::make('nup')
                    ->numeric(),
                TextInput::make('nomor_polisi'),
                TextInput::make('nomor_bpkb'),
                TextInput::make('nomor_mesin'),
                TextInput::make('nomor_rangka'),
                TextInput::make('tahun')
                    ->numeric(),
                TextInput::make('asal_kendaraan'),
                TextInput::make('nama_kepemilikan'),
                TextInput::make('kapasitas_mesin'),
                TextInput::make('kode_uakpb'),
                
                 // ======================
                // STATUS KENDARAAN
                // ======================
                Select::make('status')
                    ->label('Status Kendaraan')
                    ->options([
                        'Ready' => 'Ready',
                        'Dipakai' => 'Dipakai',
                        'Maintenance' => 'Servis',
                    ])
                    ->required()
                    ->default('ready'),

                // ======================
                // KONDISI KENDARAAN
                // ======================
                Select::make('kondisi')
                    ->label('Kondisi Kendaraan')
                    ->options([
                        'Baik' => 'Baik',
                        'Rusak Ringan' => 'Rusak Ringan',
                        'Rusak Berat' => 'Rusak Berat',
                        'Servis' => 'Servis',
                    ])
                    ->required()
                    ->default('Baik'),
            ]);
    }
}
