<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CantanteController;
use App\Http\Controllers\CancionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');






Route::prefix('cantantes')->group(function () {

    
    Route::get('/', [CantanteController::class, 'readAll']);

    // Crear 
    Route::post('/create', [CantanteController::class, 'create']);

    // Mostrar 
    Route::get('/{id}', [CantanteController::class, 'readOne']);

    // Actualizar u
    Route::put('/update/{id}', [CantanteController::class, 'update']);

    // Desactivar 
    Route::delete('/{id}/deactivate', [CantanteController::class, 'delete']);
});


Route::prefix('canciones')->group(function () {

    // Listar todas las canciones
    Route::get('/', [CancionController::class, 'readAll']);

    // Crear una nueva canción
    Route::post('/create', [CancionController::class, 'create']);

    // Mostrar una a
    Route::get('/{id}', [CancionController::class, 'readOne']);

    // Actualizar 
    Route::put('/update/{id}', [CancionController::class, 'update']);

    // Desactivar (
    Route::delete('/{id}/deactivate', [CancionController::class, 'delete']);
});

