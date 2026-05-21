<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MaterialController;

Route::get('/', function () { return view('index'); });

Route::get('/acerca', function () { return view('acerca'); });

Route::get('/productos', [ProductoController::class, 'listar']);

Route::get('/carrito', [App\Http\Controllers\CompraController::class, 'verCarrito']);

Route::post('/carrito/agregar/{id}', [App\Http\Controllers\CompraController::class, 'agregarAlCarrito']);

Route::post('/carrito/actualizar/{id}', [App\Http\Controllers\CompraController::class, 'actualizarCarrito']);

Route::post('/carrito/eliminar/{id}', [App\Http\Controllers\CompraController::class, 'eliminarDelCarrito']);

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');

Route::post('/login', [AuthController::class, 'iniciarSesion']);

Route::get('/registro', function () { return view('usuarios.registro'); });

Route::post('/registro', [UsuarioController::class, 'guardar']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

    Route::get('/usuarios', [UsuarioController::class, 'listar']);

    Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'editar']);

    Route::put('/usuarios/{id}', [UsuarioController::class, 'actualizar']);

    Route::delete('/usuarios/{id}', [UsuarioController::class, 'eliminar']);

    Route::get('/materiales', [App\Http\Controllers\MaterialController::class, 'listar']);

    Route::get('/materiales/agregar', [App\Http\Controllers\MaterialController::class, 'agregar']);

    Route::post('/materiales/agregar', [App\Http\Controllers\MaterialController::class, 'guardar']);

    Route::get('/materiales/{id}/editar', [App\Http\Controllers\MaterialController::class, 'editar']);

    Route::put('/materiales/{id}', [App\Http\Controllers\MaterialController::class, 'actualizar']);

    Route::delete('/materiales/{id}', [App\Http\Controllers\MaterialController::class, 'eliminar']);

    Route::get('/productos/agregar', [ProductoController::class, 'agregar']);

    Route::post('/productos/agregar', [ProductoController::class, 'guardar']);

    Route::get('/productos/{id}/editar', [ProductoController::class, 'editar']);

    Route::put('/productos/{id}', [ProductoController::class, 'actualizar']);

    Route::delete('/productos/{id}', [ProductoController::class, 'eliminar']);

    Route::get('/compras/verificar-pago', [App\Http\Controllers\CompraController::class, 'verificarPago']);
    
    Route::get('/compras/historial', [App\Http\Controllers\CompraController::class, 'historial']);
});
