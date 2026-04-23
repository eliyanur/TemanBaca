<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Peminjaman;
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
    View::composer('*', function ($view) {

        $notif_terlambat = collect();

        if (auth()->check() && auth()->user()->role === 'user') {

            $notif_terlambat = Peminjaman::with('buku')
                ->where('user_id', auth()->id())
                ->where('status', 'disetujui')
                ->whereDate('tanggal_kembali', '<', now())
                ->get();
        }

        $view->with('notif_terlambat', $notif_terlambat);
    });
}
}
