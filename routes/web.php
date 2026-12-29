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


// Route::get('/run-migrations', function () {
//     Artisan::call('migrate', ['--force' => true]);

//     return nl2br(Artisan::output());
// });

// Route::get('/fresh-migrations', function () {
//     Artisan::call('migrate:fresh', ['--force' => true]);

//     return nl2br(Artisan::output());
// });

// Route::get('/run-seeders', function () {
//     Artisan::call('db:seed', ['--force' => true]);

//     return nl2br(Artisan::output());
// });

// Route::get('/storage-link', function () {
//     $target = storage_path('app/public');
//     $link = public_path('storage');

//     if (file_exists($link)) {
//         return 'Storage link or directory already exists.';
//     }

//     if (!File::exists($target)) {
//         return 'Storage target directory does not exist.';
//     }

//     Artisan::call('storage:link');

//     return nl2br(Artisan::output());
// });

// Route::get('/optimize-app', function () {
//     Artisan::call('optimize');

//     return nl2br(Artisan::output());
// });

// Route::get('/clear-cache', function () {
//     Artisan::call('optimize:clear');

//     return nl2br(Artisan::output());
// });