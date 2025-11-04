<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController; // PASTIKAN BARIS INI ADA!
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// RUTE DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // RUTE DEFAULT LARAVEL BREEZE (UNTUK PROFILE)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // PERBAIKAN CRUCIAL: Hanya butuh satu baris ini untuk CRUD Produk!
    // Ini akan otomatis membuat 7 rute (index, create, store, edit, update, destroy, show)
    Route::resource('produks', ProdukController::class); 
});

require __DIR__.'/auth.php';