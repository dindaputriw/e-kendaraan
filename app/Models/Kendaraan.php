<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';
    public $timestamps = false;
    protected $guarded = [];

    protected $fillable = [
        'merk',
        'nup',
        'nomor_polisi',
        'nomor_bpkb',
        'nomor_mesin',
        'nomor_rangka',
        'tahun',
        'asal_kendaraan',
        'nama_kepemilikan',
        'kapasitas_mesin',
        'kode_uakpb',
        'status',
        'foto',
        'kondisi'
    ];

    // 1 Kendaraan → banyak Pengajuan
    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'id_kendaraan'); //perubahan dari hasMany ke hasOne
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'Ready');
    }

    
}
