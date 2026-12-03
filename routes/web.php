<?php

use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NavItemController;
use App\Http\Controllers\Admin\PageContentController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\PortfolioCustomerController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\VisualEditorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\MediaController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/layanan', [PageController::class, 'services'])->name('services');
Route::get('/portofolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/karir', [PageController::class, 'career'])->name('career');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/media/{page}/{key}', [MediaController::class, 'show'])
    ->whereNumber('page')->where('key', '[a-z0-9_.-]+')->name('media.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:Editor')->group(function () {
        Route::resource('navbar', NavItemController::class)->except(['show', 'create', 'edit'])->parameters(['navbar' => 'navItem']);
        Route::patch('navbar/{navItem}/toggle', [NavItemController::class, 'toggle'])->name('navbar.toggle');

        Route::get('settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SiteSettingController::class, 'update'])->name('settings.update');

        Route::get('visual-editor', [VisualEditorController::class, 'index'])->name('visual-editor.index');
        Route::post('visual-editor/save', [VisualEditorController::class, 'save'])->name('visual-editor.save');
        Route::post('visual-editor/element', [VisualEditorController::class, 'saveElement'])->name('visual-editor.element');
        Route::post('visual-editor/media', [VisualEditorController::class, 'saveMedia'])->name('visual-editor.media');
        Route::post('visual-editor/media/reset', [VisualEditorController::class, 'resetMedia'])->name('visual-editor.media.reset');

        Route::resource('pages', PageContentController::class)->except(['show', 'create']);
        Route::post('pages/{page}/sections', [PageContentController::class, 'storeSection'])->name('pages.sections.store');
        Route::get('pages/{page}/sections/{section}/edit', [PageContentController::class, 'editSection'])->name('pages.sections.edit');
        Route::put('pages/{page}/sections/{section}', [PageContentController::class, 'updateSection'])->name('pages.sections.update');
        Route::delete('pages/{page}/sections/{section}', [PageContentController::class, 'destroySection'])->name('pages.sections.destroy');

        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('portfolios', PortfolioController::class)->except(['show']);
        Route::resource('customers', PortfolioCustomerController::class)->except(['show', 'create', 'edit']);
    });

    Route::middleware('role:HR Manager')->group(function () {
        Route::resource('careers', CareerController::class)->except(['show']);
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::put('messages/{message}', [ContactMessageController::class, 'update'])->name('messages.update');
    });
});

// Route dinamis halaman tambahan; ditaruh paling akhir agar tidak menutupi route lain.
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show')->where('slug', '[a-z0-9-]+');
