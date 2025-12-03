<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pegawai;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ------------------------
        // 1️⃣ Buat akun ADMIN
        // ------------------------
        User::create([
            'role_user'  => 'admin',
            'email'      => 'admin@kemenag.go.id',
            'password'   => 'admin123',   // otomatis di-hash
            'id_pegawai' => null,
            'aktif'      => true,
        ]);

        // ------------------------
        // 2️⃣ Buat akun KASUBBAG
        // ------------------------
        User::create([
            'role_user'  => 'kasubbag',
            'email'      => 'kasubbag@kemenag.go.id',
            'password'   => 'kasubbag123',
            'id_pegawai' => null,
            'aktif'      => true,
        ]);

        // ------------------------
        // 3️⃣ Buat akun USER PEGAWAI dari tabel pegawai
        // ------------------------
        Pegawai::all()->each(function ($pegawai) {

            // Bersihkan nama dari gelar & simbol
            $nama = strtolower($pegawai->nama);
            $nama = preg_replace('/[,\.]/', '', $nama); // hapus titik era gelar
            $nama = preg_replace('/\b(hj|h|drs|spdi|mpdi|msi|m\.si|s\.pd|m\.pd|m\.pd\.i)\b/i', '', $nama);

            // Ambil maksimal 2 kata pertama
            $pecah = explode(" ", trim($nama));
            $namaDepan = $pecah[0] ?? "pegawai";
            $namaBelakang = $pecah[1] ?? "";

            $emailNama = strtolower($namaDepan . $namaBelakang);
            $emailDasar = $emailNama . "@kemenag.go.id";
            $emailFinal = $emailDasar;

            // ✔ Cek email agar unik
            $counter = 1;
            while (User::where('email', $emailFinal)->exists()) {
                $emailFinal = $emailNama . $counter . "@kemenag.go.id";
                $counter++;
            }

            // ✔ Create user
            User::create([
                'role_user'  => 'pegawai',
                'email'      => $emailFinal,
                'password'   => 'pegawai123',
                'id_pegawai' => $pegawai->id_pegawai,
                'aktif'      => true,
            ]);
        });
    }
}
