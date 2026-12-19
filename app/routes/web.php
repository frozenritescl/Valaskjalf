<?php

use App\Http\Controllers\Site\ConcertController;
use App\Http\Controllers\Site\FairController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\RitualController;
use App\Http\Controllers\Site\RobotsController;
use App\Http\Controllers\Site\ShopController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\WallController;
use App\Livewire\JoinForm;
use App\Livewire\ShopDirectory;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/rituales', [RitualController::class, 'index'])->name('rituales.index');
Route::get('/rituales/{number}', [RitualController::class, 'show'])->where('number', '[IVXLCDMivxlcdm]+')->name('rituales.show');

Route::get('/conciertos', [ConcertController::class, 'index'])->name('conciertos.index');
Route::get('/conciertos/{concert:slug}', [ConcertController::class, 'show'])->name('conciertos.show');
Route::get('/conciertos/{concert:slug}/calendario.ics', [ConcertController::class, 'calendar'])->name('conciertos.calendar');

Route::get('/comunidad', ShopDirectory::class)->name('comunidad');
Route::get('/tiendas/{shop:slug}', [ShopController::class, 'show'])->name('tiendas.show');

Route::get('/muro', WallController::class)->name('muro');
Route::get('/ferias', FairController::class)->name('ferias');
Route::get('/sumate', JoinForm::class)->name('sumate');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
