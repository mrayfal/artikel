<?php

use App\Http\Controllers\ArtikelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('beranda');

Route::get('/dashboard', function () {
    $artikel_terbaru = \App\Models\Artikel::latest()->get();
    return view('dashboard', compact('artikel_terbaru'));
})->name('dashboard');

Route::resource('artikel', ArtikelController::class);
