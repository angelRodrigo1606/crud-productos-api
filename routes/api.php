<?php

use App\Http\Controllers\ProductoController;
use App\Http\Controllers\TipoController;
use Illuminate\Support\Facades\Route;

Route::get('productos/search', [ProductoController::class, 'search'])->name('productos.search');
Route::apiResource('productos', ProductoController::class);

Route::patch('productos/{producto}/restore', [ProductoController::class, 'restore'])
    ->withTrashed() //que permita acceder a los productos eliminados
    ->name('productos.restore');

Route::apiResource('tipos', TipoController::class);

Route::patch('tipos/{id}/restore', [TipoController::class, 'restore'])
    ->withTrashed()
    ->name('tipos.restore');
