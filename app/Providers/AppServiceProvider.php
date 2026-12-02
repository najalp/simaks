<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator; // ← TAMBAHKAN INI
use App\Models\SiteSetting;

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
    public function boot(): void
    {
        // ========================================
        // PAGINATION: Gunakan Bootstrap
        // ========================================
        Paginator::useBootstrap(); // ← TAMBAHKAN INI
        
        // ========================================
        // SITE SETTINGS
        // ========================================
        try {
            // Coba ambil data dari database
            $site_settings = SiteSetting::first();

            // PERBAIKAN DISINI:
            // Jika $site_settings kosong (NULL), kita buat object baru (dummy)
            // agar website tidak error saat dipanggil di View.
            if (!$site_settings) {
                $site_settings = new SiteSetting();
                $site_settings->site_name = 'Logis Default';
                $site_settings->site_description = 'Deskripsi sementara.';
                $site_settings->email = 'email@default.com';
                $site_settings->phone = '-';
                $site_settings->address = '-';
            }

            // Bagikan data (entah dari DB atau dummy) ke semua view
            View::share('site_settings', $site_settings);
            
        } catch (\Exception $e) {
            // Jika tabel belum ada sama sekali (error fatal SQL), 
            // kita buat object kosong agar halaman tetap bisa loading (setidaknya putih/kosong)
            $dummy = new SiteSetting();
            View::share('site_settings', $dummy);
        }
    }
}