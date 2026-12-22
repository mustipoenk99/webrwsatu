<?php

namespace App\Providers;

use App\Models\Galeri;
use App\Models\LayananSurat;
use App\Models\Usulan;
use App\Policies\LayananSuratPolicy;
use App\Policies\UsulanPolicy;
use App\Services\SettingService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * Bagikan pengaturan portal publik & slide kegiatan header ke template Blade,
     * daftarkan policy RBAC, serta aktifkan pagination Bootstrap 5.
     */
    public function boot(SettingService $settingService): void
    {
        Paginator::useBootstrapFive();
        Gate::policy(LayananSurat::class, LayananSuratPolicy::class);
        Gate::policy(Usulan::class, UsulanPolicy::class);

        View::composer(['layouts.*', 'public.*', 'admin.*'], function ($view) use ($settingService) {
            if (!array_key_exists('settings', $view->getData())) {
                $view->with('settings', $settingService->allPublic());
            }
        });

        View::composer('layouts.app', function ($view) {
            if (!array_key_exists('headerSlides', $view->getData())) {
                try {
                    $slides = Galeri::query()
                        ->published()
                        ->orderByDesc('is_featured')
                        ->orderByDesc('tanggal_kegiatan')
                        ->orderByDesc('id')
                        ->limit(6)
                        ->get();
                } catch (Throwable) {
                    $slides = collect();
                }

                $view->with('headerSlides', $slides);
            }
        });
    }
}
