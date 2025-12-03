<?php

namespace App\Filament\Resources\Kendaraans\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Support\Facades\Auth;

class KendaraansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                 // Kolom Foto Kendaraan
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->square()       // foto kotak
                    ->imageSize(60),      // ukuran kecil 60px

                TextColumn::make('merk')
                    ->searchable(),
                TextColumn::make('nup')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nomor_polisi')
                    ->searchable(),
                TextColumn::make('nomor_bpkb')
                    ->searchable(),
                TextColumn::make('nomor_mesin')
                    ->searchable(),
                TextColumn::make('nomor_rangka')
                    ->searchable(),
                TextColumn::make('tahun')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('asal_kendaraan')
                    ->searchable(),
                TextColumn::make('nama_kepemilikan')
                    ->searchable(),
                TextColumn::make('kapasitas_mesin')
                    ->searchable(),
                TextColumn::make('kode_uakpb')
                    ->searchable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('kondisi')
                    ->searchable(),    
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
