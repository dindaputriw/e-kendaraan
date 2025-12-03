<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Response;

class DownloadController extends Controller
{
    public function downloadPengajuan(Pengajuan $pengajuan): Response
    {
        // Load relasi kendaraan
        $pengajuan->load('kendaraan');
        $kendaraan = $pengajuan->kendaraan;

        // Pastikan pengajuan disetujui dan kendaraan tersedia
        if ($pengajuan->status_pengajuan !== 'disetujui' || !$kendaraan) {
            abort(403, 'Akses ditolak atau data kendaraan tidak ditemukan.');
        }

        // =========================
        // TTD Base64 Aman
        // =========================
        $base64Image = null;
        $ttdPath = $pengajuan->ttd ? storage_path('app/public/' . $pengajuan->ttd) : null;

        if ($ttdPath && file_exists($ttdPath)) {
            $fileContents = file_get_contents($ttdPath);
            $mimeType = File::mimeType($ttdPath) ?: 'image/png';
            $base64Image = 'data:' . $mimeType . ';base64,' . base64_encode($fileContents);
        } else {
            // Placeholder tanda tangan kosong (opsional)
            // Bisa diganti dengan gambar placeholder jika ada
            $base64Image = null;
        }

        // =========================
        // Data untuk PDF
        // =========================
        $data = [
            'nama'              => $pengajuan->snap_nama,
            'nip'               => $pengajuan->snap_nip,
            'jabatan'           => $pengajuan->snap_jabatan,
            'tempat_tugas'      => $pengajuan->snap_tempat_tugas,
            'merk'              => $kendaraan->merk,
            'nomor_polisi'      => $kendaraan->nomor_polisi,
            'kondisi'           => $kendaraan->kondisi,
            'tanggal_pengajuan' => Carbon::parse($pengajuan->tanggal_pengajuan)->translatedFormat('d F Y'),
            'ttd_path'          => $base64Image,
            'nomor_surat'       => $pengajuan->nomor_surat,
            'instansi'          => 'KEMENTERIAN AGAMA REPUBLIK INDONESIA',
            'kantor'            => 'KANTOR KEMENTERIAN AGAMA KOTA SURABAYA',
        ];

        // =========================
        // Generate PDF
        // =========================
        return Pdf::loadView('pdf.pengajuan_template', $data)
            ->setPaper('A4', 'portrait')
            ->download('Permohonan_Kendaraan_' . $pengajuan->id_pengajuan . '.pdf');
    }
}
