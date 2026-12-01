<?php

namespace App\Providers;

use App\Models\NavItem;
use App\Models\SiteSetting;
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
        // Hanya view publik: layout menerima variabel lewat scope child saat @extends,
        // jadi satu kali composer cukup (target ganda = query dobel).
        View::composer('public.*', function ($view) {
            try {
                $navItems = NavItem::whereNull('parent_id')
                    ->where('is_active', true)
                    ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
                    ->orderBy('sort_order')
                    ->get();
                $siteSettings = SiteSetting::first() ?? new SiteSetting;
            } catch (\Throwable) {
                // Tabel belum ada (mis. migrate:fresh) — render dengan nilai kosong.
                $navItems = collect();
                $siteSettings = new SiteSetting;
            }

            $view->with(compact('navItems', 'siteSettings'));
        });
    }
}
