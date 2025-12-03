<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router; // WAJIB: Import class Router

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(Router $router): void // Inject Router untuk mendaftarkan alias
    {
        // Pendaftaran Middleware Kustom
        // Alias 'isAdmin' akan merujuk ke class \App\Http\Middleware\IsAdmin::class
        $router->aliasMiddleware('isAdmin', \App\Http\Middleware\IsAdmin::class); 
        
        // Alias 'isPegawai' akan merujuk ke class \App\Http\Middleware\IsPegawai::class
        $router->aliasMiddleware('isPegawai', \App\Http\Middleware\IsPegawai::class);
    }
}