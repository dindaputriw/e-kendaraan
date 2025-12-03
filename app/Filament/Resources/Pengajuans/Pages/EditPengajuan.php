<?php

namespace App\Filament\Resources\Pengajuans\Pages;

use App\Filament\Resources\Pengajuans\PengajuanResource;
use App\Models\Kendaraan; // Import Model Kendaraan
use App\Models\Pengajuan; // 👈 WAJIB: Import Model Pengajuan
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Import Log

class EditPengajuan extends EditRecord
{
    protected static string $resource = PengajuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    
    // 🚀 SOLUSI FINAL: Update Status Kendaraan Setelah Pengajuan Disimpan
    protected function afterSave(): void
    {
        // $pengajuan sekarang dikenali sebagai instance App\Models\Pengajuan
        /** @var Pengajuan $pengajuan */ 
        $pengajuan = $this->getRecord(); 
        
        // 1. Ambil status yang baru
        $newStatus = $pengajuan->status_pengajuan;
        $kendaraan = $pengajuan->kendaraan;

        if (!$kendaraan) {
            Log::error("Gagal update status: Kendaraan tidak ditemukan untuk Pengajuan ID {$pengajuan->id_pengajuan}");
            return;
        }

        // 2. Jika status disetujui, ubah status Kendaraan menjadi 'Dipakai'
        if ($newStatus === 'disetujui') {
            
            // Cek jika status kendaraan belum 'Dipakai' (R kapital)
            if ($kendaraan->status === 'Ready') { 
                DB::transaction(function () use ($kendaraan, $pengajuan) {
                    $kendaraan->update([
                        'status' => 'Dipakai', // ⚠️ Harus 'Dipakai' (D kapital)
                    ]);
                    Log::info("SUCCESS: Pengajuan ID {$pengajuan->id_pengajuan} disetujui. Status Kendaraan ID {$kendaraan->id_kendaraan} diubah menjadi Dipakai.");
                });
            }

        } 
        // 3. Jika status ditolak atau selesai, kembalikan status Kendaraan menjadi 'Ready'
        else if (in_array($newStatus, ['selesai', 'ditolak'])) {
            
            // Cek jika status kendaraan masih 'Dipakai'
            if ($kendaraan->status === 'Dipakai') { 
                 DB::transaction(function () use ($kendaraan, $pengajuan) {
                    $kendaraan->update([
                        'status' => 'Ready', // ⚠️ Harus 'Ready' (R kapital)
                    ]);
                    Log::info("SUCCESS: Pengajuan ID {$pengajuan->id_pengajuan} selesai/ditolak. Status Kendaraan ID {$kendaraan->id_kendaraan} dikembalikan menjadi Ready.");
                });
            }
        }
    }
}

