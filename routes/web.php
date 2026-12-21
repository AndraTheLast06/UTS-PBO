<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExampleController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\CategoryController;

// Halaman utama
Route::redirect('/', '/equipments');

// Route inventaris
Route::resource('equipments', EquipmentController::class);

// Route kategori
Route::resource('categories', CategoryController::class)
    ->only(['index', 'destroy']);

// Route contoh (tetap dipertahankan)
Route::get('/example', [ExampleController::class, 'index'])->name('example.index');
Route::get('/example/create', [ExampleController::class, 'create'])->name('example.create');
Route::post('/example', [ExampleController::class, 'store'])->name('example.store');
Route::get('/example/{kode}/edit', [ExampleController::class, 'edit'])->name('example.edit');
Route::get('/example/{kode}', [ExampleController::class, 'show'])->name('example.show');
Route::put('/example/{kode}', [ExampleController::class, 'update'])->name('example.update');
Route::delete('/example/{kode}', [ExampleController::class, 'destroy'])->name('example.destroy');
