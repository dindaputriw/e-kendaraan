<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SipArsip extends Model
{
    use HasFactory;

    protected $table = 'sip_arsip';
    protected $primaryKey = 'id_arsip';
    public $timestamps = false;

    protected $fillable = [
        'id_pengajuan',
        'nomor_sip',
        'file_pdf',
    ];

    // Arsip → belongsTo Pengajuan
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'id_pengajuan');
    }
}
