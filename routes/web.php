<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SistemaController;
use App\Http\Controllers\AuthController;


// Login
Route::get('/', [AuthController::class, 'index']);
Route::post('/login',[AuthController::class, 'login']);
Route::get('/logout',[AuthController::class, 'logout']);


// Rutas protegidas
Route::middleware(['login'])->group(function () {

    Route::get('/dashboard', [SistemaController::class,'dashboard']);

    Route::get('/clientes', [SistemaController::class,'clientes']);

    Route::get('/reportes', [SistemaController::class,'reportes']);


    // CRUD PRODUCTOS

    Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');

    Route::get('productos/create', [ProductoController::class, 'create'])->name('productos.create');

    Route::post('productos/store', [ProductoController::class, 'store'])->name('productos.store');

    Route::get('productos/show/{id}', [ProductoController::class, 'show'])->name('productos.show');

    Route::get('productos/edit/{id}', [ProductoController::class, 'edit'])->name('productos.edit');

    Route::put('productos/update/{id}', [ProductoController::class, 'update'])->name('productos.update');

    Route::get('productos/{id}/delete', [ProductoController::class,'confirmDelete'])->name('productos.delete');

    Route::delete('productos/delete/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');



});




