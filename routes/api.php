<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Esp32Controller;
use App\Http\Controllers\AccionesController;

Route::apiResource('usuario', UsuarioController::class);
Route::apiResource('esp32', Esp32Controller::class);
Route::apiResource('acciones', AccionesController::class);

Route::get('/test', function () {
    return response()->json([
        'message' => 'Backend Laravel conectado correctamente'
    ]);
});

Route::get('/usuarios', function () {

    return response()->json([
        [
            'id' => 1,
            'nombre' => 'David',
            'rol' => 'Administrador'
        ],
        [
            'id' => 2,
            'nombre' => 'Juan',
            'rol' => 'Usuario'
        ]
    ]);

});