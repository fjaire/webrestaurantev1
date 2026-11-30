<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ProductosController;
use Illuminate\Support\Facades\Route;

// ==================================================
// RUTA PÚBLICA
// ==================================================

Route::get('/', function () {
    return view('welcome');
})->name('inicio');

// ==================================================
// RUTAS PARA VISITANTES NO AUTENTICADOS
// ==================================================

Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');

    // REGISTRO
    Route::get('/registro', [RegistroController::class, 'create'])
        ->name('registro');

    Route::post('/registro', [RegistroController::class, 'store'])
        ->name('registro.store');

});

// ==================================================
// RUTAS PARA USUARIOS AUTENTICADOS
// ==================================================

Route::middleware('auth')->group(function () {

    // CERRAR SESIÓN
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // ==============================================
    // CRUD DE PRODUCTOS
    // ==============================================

    Route::get('/productos/crear', [ProductosController::class, 'crear'])
        ->name('productos.crear');

    Route::post('/productos/store', [ProductosController::class, 'store'])
        ->name('productos.store');

    Route::get('/productos/leer', [ProductosController::class, 'leer'])
        ->name('productos.leer');

    Route::get('/productos/pdf', [ProductosController::class, 'reportePdf'])
        ->name('productos.pdf');

    Route::put('/productos/{producto}', [ProductosController::class, 'update'])
        ->name('productos.update');

    Route::get('/productos/eliminar', [ProductosController::class, 'eliminar'])
        ->name('productos.eliminar');

    Route::post('/productos/destroy', [ProductosController::class, 'destroy'])
        ->name('productos.destroy');

    // ==============================================
    // CARRITO DE COMPRAS
    // ==============================================

    Route::get('/carrito', [CarritoController::class, 'index'])
        ->name('carrito.index');

    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])
        ->name('carrito.agregar');

    Route::post('/carrito/actualizar/{producto}', [CarritoController::class, 'actualizar'])
        ->name('carrito.actualizar');

    Route::post('/carrito/eliminar/{producto}', [CarritoController::class, 'eliminar'])
        ->name('carrito.eliminar');

    Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])
        ->name('carrito.vaciar');

    // ==============================================
    // CATÁLOGO / INVENTARIO DE COMIDAS
    // ==============================================

    Route::get('/catalogo', [CatalogoController::class, 'index'])
        ->name('catalogo.index');

    Route::get('/catalogo/imagen/{producto}', [CatalogoController::class, 'imagen'])
        ->name('catalogo.imagen');

    Route::get('/api/catalogo', [CatalogoController::class, 'apiIndex'])
        ->name('api.catalogo.index');

    Route::get('/api/catalogo/{producto}', [CatalogoController::class, 'apiShow'])
        ->name('api.catalogo.show');

    Route::get('/api/categorias', [CatalogoController::class, 'apiCategorias'])
        ->name('api.categorias.index');

});
