<?php

namespace App\Providers;

use App\Models\PembelianBahan;
use Illuminate\Support\ServiceProvider;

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
        // Custom route model binding untuk pembelian bahan
        \Route::bind('pembelian', function ($value) {
            return PembelianBahan::where('id_transaksi_pembelian', $value)->firstOrFail();
        });
    }
}
