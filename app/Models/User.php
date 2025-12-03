<?php

namespace App\Models;

use Filament\Panel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'role_user',
        'email',
        'password',
        'id_pegawai',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = Hash::make($value);
        }
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }


    // ==========================
    // FILAMENT MUST RETURN STRING
    // ==========================

    public function getFilamentName(): string
    {
        return $this->email ?: 'User';
    }

    public function getFilamentEmail(): string
    {
        return $this->email ?: 'unknown@example.com';
    }

    public function getFilamentAvatar(): ?string
    {
        return null;
    }

    public function getNameAttribute()
    {
        return $this->email; // Filament butuh nama untuk header
    }

    // Tambahkan di dalam class User
    public function isAdmin(): bool
    {
        // Mengecek apakah role_user adalah 'admin'
        return $this->role_user === 'admin';
    }

    public function isPegawai(): bool
    {
        // Mengecek apakah role_user adalah 'pegawai'
        return $this->role_user === 'pegawai';
    }

        public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isAdmin();
        }

        if ($panel->getId() === 'pegawai') {
            return $this->isPegawai();
        }

        return false;
    }
}

