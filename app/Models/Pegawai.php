<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';
    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'tempat_tugas',
    ];

    // 1 Pegawai → 1 User
    public function user()
    {
        return $this->hasOne(User::class, 'id_pegawai');
    }

    // 1 Pegawai → banyak Pengajuan
    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'id_pegawai');
    }
}
