<?php

use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/work', [PageController::class, 'work'])->name('work');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');

foreach (['compare', 'how-it-works', 'about', 'start', 'contact', 'privacy', 'terms', 'thank-you'] as $slug) {
    Route::get('/' . $slug, [PageController::class, 'show'])->defaults('slug', $slug)->name($slug);
}

// The request popup, contact form and brief all post here.
Route::post('/inquiry', [InquiryController::class, 'store'])
    ->middleware('throttle:6,10')
    ->name('inquiry.store');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

// Old addresses from the static site keep working.
Route::permanentRedirect('/index.html', '/');
foreach (['services', 'pricing', 'compare', 'how-it-works', 'about', 'start', 'contact', 'privacy', 'terms', 'thank-you'] as $old) {
    Route::permanentRedirect('/' . $old . '.html', '/' . $old);
}


Route::get('/run-migrations', function () {
    Artisan::call('migrate', ['--force' => true]);

    return nl2br(Artisan::output());
});