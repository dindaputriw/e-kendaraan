<?php

namespace App\Filament\Actions;

use Carbon\Carbon;
use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use PDF; // <--- PENTING: Menggunakan Facade PDF (Alias dari Barryvdh\DomPDF\Facade\Pdf::class)

/**
 * Action yang dapat digunakan ulang untuk membuat dan mengunduh PDF surat 
 * permohonan kendaraan dinas dari record Pengajuan.
 */
class ExportPengajuanAction
{
    // Fungsi statis yang mengembalikan objek Action Filament
    public static function make(): Action
    {
        return Action::make('Cetak PDF')
            ->label('Cetak Surat')
            ->icon('heroicon-o-document-arrow-down')
            ->color('success')
            ->action(function (Pengajuan $record) {
                
                // A. AMBIL DATA KENDARAAN VIA RELASI (Kendaraan() harus ada di model Pengajuan)
                $kendaraan = $record->kendaraan; 

                if (!$kendaraan) {
                    Log::error('Data kendaraan terkait tidak ditemukan untuk pengajuan ID: ' . $record->id_pengajuan);
                    return Notification::make()
                        ->title('Gagal Mencetak')
                        ->body('Data kendaraan tidak lengkap atau tidak ditemukan. Pastikan relasi "kendaraan" berfungsi.')
                        ->danger()
                        ->send();
                }

                // B. LOGIKA KONVERSI TTD (GAMBAR) KE BASE64
                $ttd_path = null; 
                $filePath = $record->ttd; // Ambil path file TTD dari database
                
                if ($filePath && Storage::disk('public')->exists($filePath)) {
                    try {
                        $fileContents = Storage::disk('public')->get($filePath);
                        
                        $mimeType = 'image/jpeg'; 
                        
                        if (class_exists('finfo')) {
                            $finfo = new \finfo(FILEINFO_MIME_TYPE);
                            $mimeType = $finfo->buffer($fileContents);
                        } else {
                            $extension = pathinfo($filePath, PATHINFO_EXTENSION);
                            if ($extension === 'png') {
                                $mimeType = 'image/png';
                            }
                        }
                        
                        if ($fileContents && $mimeType) {
                             $ttd_path = 'data:' . $mimeType . ';base64,' . base64_encode($fileContents);
                        }
                        
                    } catch (\Exception $e) {
                        Log::error('Gagal memproses file TTD: ' . $e->getMessage());
                        return Notification::make()
                            ->title('Gagal Membaca File TTD')
                            ->body('Pastikan file TTD ada di storage dan dapat diakses. Error: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }

                // C. MEMETAKAN DATA KE VARIABEL TEMPLATE
                $data = [
                    'nomor_surat'       => $record->nomor_surat ?? '001/Kk.13.29.01/PPKD.01/' . Carbon::now()->translatedFormat('m/Y'),
                    'tanggal_pengajuan' => Carbon::parse($record->tanggal_pengajuan)->translatedFormat('d F Y'),
                    'nama'              => $record->snap_nama, 
                    'nip'               => $record->snap_nip, 
                    'jabatan'           => $record->snap_jabatan, 
                    'tempat_tugas'      => $record->snap_tempat_tugas, 
                    
                    'merk'              => $kendaraan->merk,
                    'nomor_polisi'      => $kendaraan->nomor_polisi, 
                    'kondisi'           => $kendaraan->kondisi, 
                    
                    'ttd'          => $ttd_path,
                ];

                // D. GENERATE PDF dan DOWNLOAD
                $pdf = FacadePdf::loadView('pdf.pengajuan_template', $data); // <--- Sekarang harusnya bekerja

                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf->stream();
                }, 'Permohonan_Kendaraan_' . $record->id_pengajuan . '.pdf');
            });
    }
}