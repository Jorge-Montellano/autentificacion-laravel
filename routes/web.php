<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;


Route::get('/', function () {
      echo "Inicio Proyecto 2. CRUD";
});


// CRUD

//Listar

Route::get('productos', [ProductoController::class, 'index'])->name('productos.index');

Route::get('productos/create', [ProductoController::class, 'create'])->name('productos.create');

Route::post('productos/store', [ProductoController::class, 'store'])->name('productos.store');

Route::get('productos/show/{id}', [ProductoController::class, 'show'])->name('productos.show');

Route::get('productos/edit/{id}', [ProductoController::class, 'edit'])->name('productos.edit');

Route::put('productos/update/{id}', [ProductoController::class, 'update'])->name('productos.update');

Route::get('productos/{id}/delete', [ProductoController::class,'confirmDelete'])->name('productos.delete');

Route::delete('productos/delete/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
