<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DashboardController;
use App\Models\Pembelian;

Route::get('/', function () {
    return view('home');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('supplier', SupplierController::class)->middleware('auth');

Route::resource('barang', BarangController::class)->middleware('auth');

Route::middleware('auth')->group(function () {
    // Resource tanpa show
    Route::resource('pembelian', PembelianController::class)
        ->except(['show']);

    // Export PDF
    Route::get('/pembelian/export-pdf', [PembelianController::class, 'exportPDF'])
        ->name('pembelian.exportPDF');
});

Route::middleware('auth')->group(function () {
    // Resource tanpa show
    Route::resource('penjualan', PenjualanController::class)
        ->except(['show']);

    // Export PDF
    Route::get('/penjualan/export-pdf', [PenjualanController::class, 'exportPDF'])
        ->name('penjualan.exportPDF');
});


require __DIR__ . '/auth.php';
