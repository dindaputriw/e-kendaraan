<?php

namespace App\Providers\Filament;

// Tidak perlu import IsPegawai::class karena kita menggunakan alias 'isPegawai'
use Filament\Http\Middleware\Authenticate;
use Filament\View\PanelsRenderHook;

use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PegawaiPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // PERBAIKAN LOKASI GAMBAR: Menggunakan 'storage/kemenag.png'
        $backgroundImageUrl = asset('storage/kemenag.png');
        
        return $panel
            ->id('pegawai')
            ->path('pegawai')
            ->brandName('Kementerian Agama Kota Surabaya') 
            // Menonaktifkan login bawaan Filament karena kita pakai Breeze
            // ->login() 
            ->authGuard('web')
            ->brandLogo(fn () => view('filament.logo')) 
            ->brandLogoHeight('2.5rem') 
            ->colors([
                'primary' => Color::hex('#006316'),
            ])

            //background untuk tampilan dashboard setelah login
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                // Menggunakan variabel $backgroundImageUrl yang sudah dievaluasi PHP
                fn (): string => <<<"HTML"
                    <style>
                        /* 1. Setting Background Body (Gambar Latar) */
                        body {
                            /* Menggunakan nilai URL yang sudah digenerate PHP dari 'storage/kemenag.png' */
                            background-image: url("{$backgroundImageUrl}"); 
                            
                            background-size: cover;
                            background-position: center;
                            background-attachment: fixed;
                            background-repeat: no-repeat;
                        }

                        /* 2. Setting Transparansi Container */
                        .fi-sidebar, .fi-main, .fi-topbar {
                            /* Ubah alpha (0.85) untuk mengatur transparansi. 1 = solid, 0 = bening */
                            background-color: rgba(255, 255, 255, 0.65) !important; 
                            backdrop-filter: blur(5px);
                        }

                        /* --- 3. KUSTOMISASI WARNA MENU SIDEBAR --- */
                        
                        /* A. Warna Teks & Ikon Menu (Kondisi Normal) */
                        .fi-sidebar-nav .fi-sidebar-item-button {
                            color: #374151; /* Abu-abu gelap */
                            /* color: #000000;  <- Gunakan ini jika ingin Hitam Pekat */
                        }

                        /* B. Warna Saat Mouse Hover (Disorot) */
                        .fi-sidebar-nav .fi-sidebar-item-button:hover {
                            background-color: rgba(0, 0, 0, 0.05); /* Latar sedikit gelap */
                            color: #000000; /* Teks jadi hitam */
                        }

                        /* C. Warna Menu yang Sedang AKTIF (Halaman yang dibuka) */
                        .fi-sidebar-nav .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                            background-color: rgba(34, 197, 94, 0.2) !important; /* Latar Hijau Muda Transparan */
                            color: #15803d !important; /* Teks Hijau Tua */
                        }
                        
                        /* D. Warna Label Grup (Judul Bagian) */
                        .fi-sidebar-group-label span {
                            color: #4b5563; /* Abu-abu medium */
                            font-weight: bold;
                        }

                        /* --- Kustomisasi Mode Gelap (Dark Mode) --- */
                        @media (prefers-color-scheme: dark) {
                            body {
                                /* Menambahkan overlay gelap untuk mode gelap jika gambar terlalu terang */
                                background-color: rgba(0, 0, 0, 0.2); 
                            }
                            .fi-sidebar, .fi-main, .fi-topbar {
                                background-color: rgba(17, 24, 39, 0.65) !important;
                            }
                            
                            /* Warna menu saat dark mode */
                            .fi-sidebar-nav .fi-sidebar-item-button {
                                color: #e5e7eb; /* Putih terang */
                            }
                            
                            .fi-sidebar-nav .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                                background-color: rgba(34, 197, 94, 0.4) !important;
                                color: #4ade80 !important; /* Hijau terang */
                            }
                        }
                    </style>
                HTML,
            )
            // --------------------------

            ->discoverResources(
                in: app_path('Filament/Pegawai/Resources'),
                for: 'App\Filament\Pegawai\Resources'
            )
            ->discoverPages(
                in: app_path('Filament/Pegawai/Pages'),
                for: 'App\Filament\Pegawai\Pages'
            )
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(
                in: app_path('Filament/Pegawai/Widgets'),
                for: 'App\Filament\Pegawai\Widgets'
            )
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            // Middleware Kustom: Hanya izinkan user dengan role 'pegawai'
            ->authMiddleware([
                'isPegawai', // Alias yang didaftarkan di AppServiceProvider
            ]);
    }
}