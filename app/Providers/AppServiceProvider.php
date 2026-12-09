<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        if (app()->environment('remote') || config('sdi.force_https')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('req-limit', function ($request) {
            return Limit::perMinutes(5, 300)  // 300 requests per 5 minutes
                ->by($request->ip())
                ->response(function ($request, array $headers) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Terlalu banyak percobaan. Silakan coba lagi dalam 5 menit.',
                        'retry_after' => $headers['Retry-After'] ?? null,
                    ], 429);
                });
        });

        \Illuminate\Support\Facades\View::composer('himasti.*', function ($view) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('pengaturan_situs')) {
                    $view->with('site', \App\Models\PengaturanSitus::aktif());
                } else {
                    $view->with('site', new \App\Models\PengaturanSitus(['nama_situs' => 'HIMASTI IT Del']));
                }
                $view->with('contactSettings', \App\Models\SiteSetting::allCached());
                $req = request();
                if (! $view->offsetExists('currentAnggota')) {
                    $aid = $req->session()->get('anggota_id');
                    $view->with('currentAnggota', $aid ? \App\Models\Anggota::find($aid) : null);
                }
                if (! $view->offsetExists('currentPengurus')) {
                    $pid = $req->session()->get('pengurus_id');
                    $view->with('currentPengurus', $pid ? \App\Models\AkunPengurus::with('divisi')->find($pid) : null);
                }
            } catch (\Throwable $e) {
                $view->with('site', new \App\Models\PengaturanSitus(['nama_situs' => 'HIMASTI IT Del']));
            }
        });
    }
}
