<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::prefix('posts')->group(function () {
    Route::get("/listar", [PostController::class, 'listar']);

    Route::get('/insertar', function () {
        return view('posts.insertar');
    });

    Route::post('/insertar', [PostController::class, 'insertar']);

    Route::get('/modificar/{id}',[PostController::class, 'mostrarFormularioDeEdicion']);
    Route::post('/modificar',[PostController::class, 'modificar']);

    Route::get('/eliminar/{id}', [PostController::class, 'eliminar']);  
});


