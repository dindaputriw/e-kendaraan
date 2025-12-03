<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('kendaraan', function (Blueprint $table) {
            if (!Schema::hasColumn('kendaraan', 'status')) {
                $table->enum('status', ['Ready', 'Dipakai', 'Perawatan'])
                    ->default('Ready')
                    ->after('id_kendaraan');
            }

            if (!Schema::hasColumn('kendaraan', 'kondisi')) {
                $table->enum('kondisi', ['Baik', 'Rusak'])
                    ->default('Baik')
                    ->after('status');
            }
        });
    }

    /**
     * Membatalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('kendaraan', function (Blueprint $table) {
            if (Schema::hasColumn('kendaraan', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('kendaraan', 'kondisi')) {
                $table->dropColumn('kondisi');
            }
        });
    }
};
