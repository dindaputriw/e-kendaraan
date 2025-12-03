<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log; // 👈 Import Log

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';
    protected $primaryKey = 'id_pengajuan';
    public $timestamps = false;

    protected $fillable = [
        'id_pegawai',
        'id_kendaraan',
        'status_pengajuan',
        'snap_nip',
        'snap_nama',
        'snap_jabatan',
        'snap_tempat_tugas',
        'tanggal_pengajuan',
        'ttd',
        'nomor_surat',
        // Pastikan 'alasan_penolakan' juga ada di fillable jika Anda menambahkannya di form
    ];

    protected static function booted()
    {
        static::saving(function ($pengajuan) {
            // 1. Logika generate nomor surat yang sudah ada
            // Generate nomor surat jika status berubah menjadi 'disetujui' dan belum ada nomor
            if ($pengajuan->status_pengajuan === 'disetujui' && empty($pengajuan->nomor_surat)) {
                $pengajuan->nomor_surat = self::generateNomorSurat();
            }
        });
    }
    // ----------------------------------------------------------------------


    public static function generateNomorSurat(): string
    {
        // Gunakan transaction untuk mencegah Race Condition pada penomoran
        return DB::transaction(function () {
            $bulan = Carbon::now()->format('m');
            $tahun = Carbon::now()->format('Y');

            // Ambil nomor urut terakhir bulan ini DENGAN LOCK
            // Menggunakan lockForUpdate() akan mengunci baris yang diambil
            // sampai transaksi selesai, mencegah proses lain mengambil nomor yang sama.
            $last = DB::table('pengajuan')
                // Tambahkan 'FOR UPDATE' di query SQL
                ->lockForUpdate()
                ->whereYear('tanggal_pengajuan', $tahun)
                ->whereMonth('tanggal_pengajuan', $bulan)
                ->whereNotNull('nomor_surat')
                ->orderByDesc('id_pengajuan')
                ->first();

            $nomorUrut = $last && $last->nomor_surat
                ? intval(substr($last->nomor_surat, 0, 3)) + 1
                : 1;

            $nomorUrut = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);

            $kodeTetap = 'Kk.13.29.01/PPKD.01';

            return "{$nomorUrut}/{$kodeTetap}/{$bulan}/{$tahun}";
        });
    }

    
    // Relasi Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    // Relasi Kendaraan
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan');
    }

    // Relasi Sip Arsip
    public function sipArsip()
    {
        return $this->hasOne(SipArsip::class, 'id_pengajuan');
    }
    
    // Method approve() dihapus karena logikanya sudah dipindahkan ke static::updated()
    // agar terpicu otomatis oleh Filament saat Admin menyimpan Resource.
}