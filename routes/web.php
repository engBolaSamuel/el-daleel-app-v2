<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Livewire\Dashboard;
use App\Livewire\Auth\Login;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'es', 'fr'])) {
        abort(400);
    }
    Session::put('locale', $locale);
    App::setLocale($locale);
    return redirect()->back();
})->name('lang.switch');

// Language Switcher
Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        Session::put('locale', $locale);
        App::setLocale($locale);
    }
    return redirect()->back();
})->name('language.switch');

// Authentication Routes
Route::get('/login', Login::class)->name('login');

// Protected Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', Dashboard::class)->name('admin.dashboard');
    
    // Geography Routes
    Route::get('/admin/geography/provinces', \App\Livewire\Geography\ProvinceIndex::class)->name('admin.geography.provinces');
    Route::get('/admin/geography/areas', \App\Livewire\Geography\AreaIndex::class)->name('admin.geography.areas');
    Route::get('/admin/geography/centers', \App\Livewire\Geography\CenterIndex::class)->name('admin.geography.centers');
    Route::get('/admin/geography/streets', \App\Livewire\Geography\StreetIndex::class)->name('admin.geography.streets');

    // Catalog Routes
    Route::get('/admin/catalog/categories', \App\Livewire\Catalog\CategoryIndex::class)->name('admin.catalog.categories');
    Route::get('/admin/catalog/sub-categories', \App\Livewire\Catalog\SubCategoryIndex::class)->name('admin.catalog.sub-categories');
    Route::get('/admin/catalog/merchants', \App\Livewire\Catalog\MerchantIndex::class)->name('admin.catalog.merchants');
    
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});
