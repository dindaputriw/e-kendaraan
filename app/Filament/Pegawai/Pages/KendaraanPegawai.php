<?php

namespace App\Filament\Pegawai\Pages;

use BackedEnum;
use Filament\Tables;
use Filament\Pages\Page;
use App\Models\Kendaraan;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;

class KendaraanPegawai extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationLabel = 'Kendaraan Ready';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    // ❌ Hapus static!
    protected string $view = 'filament.pegawai.pages.kendaraan-pegawai';

    protected function getTableQuery()
    {
        return Kendaraan::query()->where('status', 'Ready');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('merk')->label('Merk')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('nomor_polisi')->label('Nomor Polisi')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('kondisi')->label('Kondisi')->sortable(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
           Action::make('pilih')
                ->label('Pilih')
                ->color('success')
                ->action(function (Kendaraan $record) {
                    return redirect()->to(FormPengajuan::getUrl(['kendaraan' => $record->id_kendaraan]));
                })
                ->icon('heroicon-o-check'),
        ];
    }

    protected function getTableBulkActions(): array
    {
        return [];
    }
}
