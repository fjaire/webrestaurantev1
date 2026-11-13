<?php

use App\Http\Controllers\ProductosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/productos/crear', [ProductosController::class, 'crear'])->name('productos.crear');
Route::post('/productos/store', [ProductosController::class, 'store'])->name('productos.store');
Route::get('/productos/leer', [ProductosController::class, 'leer'])->name('productos.leer');
Route::put('/productos/{producto}', [ProductosController::class, 'update'])->name('productos.update');
Route::put('/productos/{producto}', [ProductosController::class, 'update'])->name('productos.update');
Route::get('/productos/eliminar', [ProductosController::class, 'eliminar'])->name('productos.eliminar');
Route::post('/productos/destroy', [ProductosController::class, 'destroy'])->name('productos.destroy');
