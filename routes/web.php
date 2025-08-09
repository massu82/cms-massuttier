<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortafolioController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\SitemapController;

use App\Http\Controllers\Admin\ClienteController as ACliente;
use App\Http\Controllers\Admin\ServicioController as AServicio;
use App\Http\Controllers\Admin\PortafolioController as APortafolio;
use App\Http\Controllers\ContactController;

Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send');


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/portafolio', [PortafolioController::class, 'index'])->name('portafolio.index');
Route::get('/portafolio/{slug}', [PortafolioController::class, 'show'])->name('portafolio.show');

Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios.index');
Route::get('/servicios/{slug}', [ServicioController::class, 'show'])->name('servicios.show');

Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('/clientes/{slug}', [ClienteController::class, 'show'])->name('clientes.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::view('/robots.txt', 'robots');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('clientes', ACliente::class);
    Route::resource('servicios', AServicio::class);
    Route::resource('portafolios', APortafolio::class);
});
//Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__ . '/auth.php';
