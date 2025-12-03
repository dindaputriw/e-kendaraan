<?php

namespace App\Filament\Resources\Pengajuans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengajuansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pegawai')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('id_kendaraan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('status_pengajuan')
                    ->searchable(),
                TextColumn::make('snap_nip')
                    ->searchable(),
                TextColumn::make('snap_nama')
                    ->searchable(),
                TextColumn::make('snap_jabatan')
                    ->searchable(),
                TextColumn::make('snap_tempat_tugas')
                    ->searchable(),
                TextColumn::make('tanggal_pengajuan')
                    ->dateTime()
                    ->sortable(),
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
