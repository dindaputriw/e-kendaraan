<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        {{-- 🔑 CSS KUSTOM UNTUK BACKGROUND GAMBAR DAN KARTU TRANSPARAN --}}
        <style>
            body {
                /* Menggunakan fungsi asset() dengan jalur 'storage/kemenag.png' */
                background-image: url("{{ asset('storage/kemenag.png') }}") !important; 
                
                /* Memastikan gambar menutupi seluruh background */
                background-size: cover !important; 
                
                /* Memastikan gambar tetap di tempatnya saat discroll */
                background-attachment: fixed !important;
                
                /* Posisi tengah */
                background-position: center center !important;
            }
            /* Menambahkan sedikit overlay gelap agar teks putih lebih terbaca */
            .overlay-bg {
                background-color: rgba(0, 0, 0, 0.4); /* Overlay hitam 40% transparan untuk kontras */
            }

            /* CSS BARU: Kartu Putih Transparan */
            .translucent-card {
                /* RGBA: Putih (255, 255, 255) dengan tingkat transparansi 0.9 (90% solid) */
                background-color: rgba(255, 255, 255, 0.7) !important;
            }
        </style>
    </head>
    
    <body class="font-sans text-gray-900 antialiased">
        
        {{-- Container utama dibungkus dengan div overlay-bg --}}
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 overlay-bg">
            
            {{-- Bagian Logo dan Judul --}}
            <div class="flex flex-col items-center mb-6">
                {{-- Logo Kemenag --}}
                <img 
                    src="{{ asset('assets/logo_kemenag.png') }}" 
                    alt="Logo Kemenag Kota Surabaya"
                    class="h-20 w-auto mb-2" 
                />
                {{-- Nama Instansi --}}
                <span class="text-lg font-bold text-white text-center">
                    Kementerian Agama Kota Surabaya
                </span>
            </div>

            {{-- Kartu Putih di tengah (CARD) --}}
            {{-- PERUBAHAN: Menghapus bg-white dan menambahkan translucent-card --}}
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 shadow-xl overflow-hidden sm:rounded-lg translucent-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>