<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use App\Http\Controllers\admin\AdminAuthController;
// Named 'home' (not 'login') so route('login') stays /login and routes can be cached (php artisan route:cache).
Route::get('/', [AdminAuthController::class, 'login'])->name('home');
// Uploaded images without an optimized copy yet: create a resized WebP on first view (see root .htaccess).
// No session/cookies so image responses stay cacheable.
Route::get('public/{dir}/{path}', [App\Http\Controllers\OptimizedImageController::class, 'show'])
    // other types only reach this when the file is not on the server → redirect to S3 (MEDIA_DISK=s3)
    ->where(['dir' => 'uploads?', 'path' => '.+\.(?i:jpe?g|png|webp|gif|avif|svg|pdf|mp4|webm|mov)'])
    ->withoutMiddleware([
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,
    ])
    ->name('optimized-image');
