<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->bigIncrements('id_user'); // Primary Key

            $table->enum('role_user', ['admin', 'kasubbag', 'pegawai'])
                  ->default('pegawai'); // Role user

            $table->string('email')->unique(); // email login

            $table->string('password'); // password login

            $table->unsignedBigInteger('id_pegawai')->nullable(); // FK ke pegawai

            $table->boolean('aktif')->default(true); // aktif status

            $table->rememberToken(); // token login

            $table->timestamps();

            // Foreign Key ke tabel pegawai
            $table->foreign('id_pegawai')
                  ->references('id_pegawai')
                  ->on('pegawai')
                  ->onDelete('set null');  // kalau pegawai dihapus user tetap ada
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
