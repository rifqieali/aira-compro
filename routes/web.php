<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IspPartnershipController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/_styleguide', function () {
    abort_unless(app()->environment('local'), 404);

    return view('styleguide');
});

Route::get('/berita', [ArticleController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('berita.show');

Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::view('/layanan', 'pages.layanan')->name('layanan');

Route::get('/kerja-sama-isp', IspPartnershipController::class)->name('kerja-sama-isp');

Route::get('/pengajuan', [SubmissionController::class, 'create'])->name('pengajuan.create');
Route::post('/pengajuan', [SubmissionController::class, 'store'])->middleware('throttle:submissions')->name('pengajuan.store');

Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
