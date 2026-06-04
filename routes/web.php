<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/welcome', function () {
    return "Welcome";
});

// ======================
// ROUTE PARAMETER
// ======================

Route::get('/show/{id?}', function ($id = 1) {
    echo "Nilai Parameter Adalah " . $id;
});

Route::get('/edit/{nama}', function ($nama) {
    echo "Nilai Parameter Adalah " . $nama;
})->where('nama', '[A-Za-z]+');

// ======================
// ROUTE NAME
// ======================

Route::get('/index', function () {
    echo "<a href='" . route('create') . "'>Akses Route dengan nama</a>";
});

Route::get('/create', function () {
    echo "Route diakses menggunakan nama";
})->name('create');

// ======================
// PRODUK ROUTE MANUAL
// ======================

Route::get('/produk/tambah', [ProdukController::class, 'store']);
Route::get('/produk/update', [ProdukController::class, 'update']);
Route::get('/produk/delete/{id}', [ProdukController::class, 'destroy']);

// ======================
// RESOURCE ROUTE
// ======================

Route::resource('produk', ProdukController::class);

// ======================
// VIEW HALAMAN
// ======================

Route::get('/halaman', function () {

    $title = 'Harry Potter';

    $konten = 'Harry Potter and the Deathly Hallows: Part 2';

    return view('konten.halaman', compact('title', 'konten'));

});

// ======================
// PELANGGAN
// ======================

Route::get('/pelanggan', [PelangganController::class, 'index']);

// ======================
// KATEGORI
// ======================

Route::get('/kategori', [KategoriController::class, 'index']);

Route::get('/kategori/store', [KategoriController::class, 'store']);

Route::get('/kategori/update', [KategoriController::class, 'update']);

Route::get('/kategori/delete', [KategoriController::class, 'delete']);

// ======================
// AUTH
// ======================

Auth::routes();

// ======================
// HOME
// ======================

Route::get('/home', [HomeController::class, 'index'])->name('home');