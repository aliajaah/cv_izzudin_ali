<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Halaman utama (menampilkan data dari database)
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');