<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\View\PanelsRenderHook; // Pastikan ini di-import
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
// use FontLib\Table\Type\name; <-- Ini tidak diperlukan

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // 1. Dapatkan URL gambar kustom
        $backgroundImageUrl = asset('storage/kemenag.png');

        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Kementerian Agama Kota Surabaya') 
            // Menonaktifkan login bawaan Filament karena kita pakai Breeze
            // ->login() 
            ->authGuard('web')
            ->brandLogo(fn () => view('filament.logo')) 
            ->brandLogoHeight('2.5rem') 
            ->colors([
                'primary' => Color::hex('#006316'),
            ])

            // 2. Tambahkan renderHook untuk Custom CSS (Background & Transparansi)
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => <<<"HTML"
                    <style>
                        /* 1. Setting Background Body (Gambar Latar) */
                        body {
                            background-image: url("{$backgroundImageUrl}"); 
                            background-size: cover;
                            background-position: center;
                            background-attachment: fixed;
                            background-repeat: no-repeat;
                        }

                        /* 2. Setting Transparansi Container */
                        .fi-sidebar, .fi-main, .fi-topbar {
                            /* Transparansi 0.65 (Putih 65% solid) */
                            background-color: rgba(255, 255, 255, 0.65) !important; 
                            backdrop-filter: blur(5px);
                        }

                        /* --- 3. KUSTOMISASI WARNA MENU SIDEBAR --- */
                        
                        /* A. Warna Teks & Ikon Menu (Kondisi Normal) */
                        .fi-sidebar-nav .fi-sidebar-item-button {
                            color: #374151; /* Abu-abu gelap */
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
                                background-color: rgba(0, 0, 0, 0.2); 
                            }
                            .fi-sidebar, .fi-main, .fi-topbar {
                                /* Transparansi 0.65 (Dark 65% solid) */
                                background-color: rgba(17, 24, 39, 0.65) !important;
                            }
                            
                            /* Warna menu saat dark mode */
                            .fi-sidebar-nav .fi-sidebar-item-button {
                                color: #e5e7eb; /* Putih terang */
                            }
                            
                            .fi-sidebar-nav .fi-sidebar-item.fi-active .fi-sidebar-item-button {
                                background-color: rgba(34, 197, 94, 0.2) !important;
                                color: #4ade80 !important; /* Hijau terang */
                            }
                        }
                    </style>
                HTML,
            )
            // ------------------------------------------------------------
            
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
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
            // Middleware Kustom: Hanya izinkan user dengan role 'admin'
            ->authMiddleware([
                'isAdmin', // Alias yang didaftarkan di AppServiceProvider
            ]);
    }
}