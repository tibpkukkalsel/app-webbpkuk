<?php

namespace App\Providers;

use App\Helpers\DateHelper;
use App\Observers\AdminAuditObserver;
use App\Services\LayoutService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        if (
            !app()->runningInConsole() &&
            (str_starts_with((string) config('app.url'), 'https://') || request()->header('X-Forwarded-Proto') === 'https')
        ) {
            URL::forceScheme('https');
        }

        View::share('bulanIndo', DateHelper::BULAN_INDO);

        View::composer(['layouts.websites', 'websites.*'], function ($view) {
            $layoutService = app(LayoutService::class);
            $view->with($layoutService->getLayoutData());
        });

        $auditedModels = [
            \App\Models\Post::class,
            \App\Models\PostGaleri::class,
            \App\Models\Foto::class,
            \App\Models\FotoItem::class,
            \App\Models\Agenda::class,
            \App\Models\Video::class,
            \App\Models\FasilitasPemesan::class,
            \App\Models\Fasilitas::class,
            \App\Models\FasilitasTarif::class,
            \App\Models\FasilitasFoto::class,
            \App\Models\FasilitasHalaman::class,
            \App\Models\Kontak::class,
            \App\Models\KontakBalasan::class,
            \App\Models\User::class,
            \App\Models\Pegawai::class,
            \App\Models\Jabatan::class,
            \App\Models\Seksi::class,
            \App\Models\Kategori::class,
            \App\Models\Hashtag::class,
            \App\Models\HeroBanner::class,
            \App\Models\Infografis::class,
            \App\Models\LinkTerkait::class,
            \App\Models\Beranda::class,
            \App\Models\Layanan::class,
            \App\Models\ProdukUmkm::class,
            \App\Models\Sambutan::class,
            \App\Models\Tentang::class,
            \App\Models\Visimisi::class,
            \App\Models\Storganisasi::class,
            \App\Models\Identitas::class,
            \App\Models\Footer::class,
        ];

        foreach ($auditedModels as $modelClass) {
            if (class_exists($modelClass)) {
                $modelClass::observe(AdminAuditObserver::class);
            }
        }
    }
}
