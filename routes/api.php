<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('productos', ProductoController::class);

Route::patch('productos/{producto}/restore', [ProductoController::class, 'restore'])
    ->withTrashed() //que permita acceder a los productos eliminados
    ->name('productos.restore');
