<?php

namespace App\Filament\Pegawai\Pages;

use BackedEnum;
use Filament\Pages\Page;
use App\Models\Pengajuan;
use Filament\Tables\Table;
use Filament\Actions\Action;
 
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;

use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Concerns\InteractsWithTable;

class RiwayatPengajuan extends Page implements HasTable
{
    use InteractsWithTable;
    
    // Konfigurasi Halaman
    protected static ?string $navigationLabel = 'Riwayat Pengajuan';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected string $view = 'filament.pegawai.pages.riwayat-pengajuan'; 
    protected static ?string $slug = 'riwayat-pengajuan';
    protected static ?int $navigationSort = 3; 

    protected ?string $heading = 'Riwayat Pengajuan Kendaraan';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns($this->getTableColumns())
            ->defaultSort('tanggal_pengajuan', 'desc')
            ->recordActions($this->getTableActions()); 
    }

    protected function getTableQuery(): Builder
    {
        $pegawaiId = Auth::user()->id_pegawai ?? null; 

        return Pengajuan::query()
            ->where('id_pegawai', $pegawaiId)
            ->with('kendaraan');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('id_pengajuan')
                ->label('ID')
                ->sortable(),

            TextColumn::make('snap_nama')
                ->label('Nama Pegawai')
                ->sortable(),
            
            TextColumn::make('status_pengajuan')
                ->label('Status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'pending' => 'warning',
                    'disetujui' => 'success',
                    'ditolak' => 'danger',
                    default => 'gray',
                })
                ->sortable(),
                
            TextColumn::make('tanggal_pengajuan')
                ->label('Tanggal')
                ->date('d M Y')
                ->sortable(),
            TextColumn::make('nomor_surat')
                ->label('Nomor Surat')
                ->sortable(),
        ];
    }
    
    protected function getTableActions(): array
    {
        return [
            Action::make('download_pengajuan')
                ->label('File Pengajuan')
                ->icon('heroicon-o-document-arrow-down')
                ->color('primary')
                // Aksi hanya muncul jika status 'disetujui'
                ->hidden(fn (Pengajuan $record) => $record->status_pengajuan !== 'disetujui')
                ->url(fn (Pengajuan $record) => url('/pegawai/download-pengajuan/' . $record->id_pengajuan))
                ->button(),
        ];
    }

    /**
     * Metode untuk men-generate PDF. TTD dikonversi ke Base64 untuk memastikan rendering di PDF.
     */
    public function generatePengajuanPDF(Pengajuan $pengajuan) // Hapus :?Response
    {
        // Karena logic sudah pindah ke DownloadController, metode ini tidak diperlukan lagi.
        return null; 
    }
}