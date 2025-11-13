<?php


use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('produks.index');
});

// Resource Route untuk CRUD Produk
Route::resource('produks', ProdukController::class);