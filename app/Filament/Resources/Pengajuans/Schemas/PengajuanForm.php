<?php

namespace App\Filament\Resources\Pengajuans\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select; // Penting: Import komponen Select
use Filament\Forms\Components\Textarea; // Tambahkan untuk Alasan Penolakan
use Filament\Schemas\Schema;

class PengajuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_pegawai')
                    ->numeric()
                    ->readOnly() // Asumsi: ID Pegawai tidak diubah di Resource
                    ->label('ID Pegawai'),
                
                TextInput::make('id_kendaraan')
                    ->numeric()
                    ->readOnly() // Asumsi: ID Kendaraan tidak diubah di Resource
                    ->label('ID Kendaraan'),
                
                // --- PERUBAHAN UTAMA: MENGGUNAKAN SELECT UNTUK STATUS ---
                Select::make('status_pengajuan')
                    ->label('Status Pengajuan')
                    ->options([
                        'pending'   => 'Menunggu Verifikasi (Pending)',
                        'disetujui' => 'Disetujui',
                        'ditolak'   => 'Ditolak',
                        'selesai'   => 'Selesai (Penggunaan Berakhir)',
                    ])
                    ->default('pending')
                    ->required()
                    ->live(), // Menggunakan live() untuk aksi bersyarat

                // Kolom tambahan untuk alasan penolakan (opsional, tampil jika ditolak)
                Textarea::make('alasan_penolakan')
                    ->label('Alasan Penolakan (Jika Ditolak)')
                    ->hidden(fn (string $operation, $state): bool => $state !== 'ditolak')
                    ->rows(3)
                    ->nullable(), // Boleh kosong jika status bukan 'ditolak'
                
                // Kolom untuk Tanggal Disetujui (opsional, tampil jika disetujui)
                DateTimePicker::make('tanggal_disetujui')
                    ->label('Tanggal Disetujui')
                    ->nullable()
                    ->hidden(fn (string $operation, $state): bool => $state !== 'disetujui'),
                // -----------------------------------------------------------
                
                TextInput::make('snap_nip')
                    ->label('NIP Pegawai (Snapshot)')
                    ->readOnly(),
                TextInput::make('snap_nama')
                    ->label('Nama Pegawai (Snapshot)')
                    ->readOnly(),
                TextInput::make('snap_jabatan')
                    ->label('Jabatan (Snapshot)')
                    ->readOnly(),
                TextInput::make('snap_tempat_tugas')
                    ->label('Tempat Tugas (Snapshot)')
                    ->readOnly(),
                
                DateTimePicker::make('tanggal_pengajuan')
                    ->label('Tanggal Pengajuan')
                    ->readOnly(),

                // Catatan: Kolom 'ttd' (tanda tangan) biasanya ditampilkan sebagai ImageColumn 
                // di halaman Resource View, bukan sebagai input di form ini, kecuali Anda ingin mengunggah ulang.
            ]);
    }
}