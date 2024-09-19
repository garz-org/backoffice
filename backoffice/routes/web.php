<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\UpvoteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\PersonaGrupoController;
use App\Http\Controllers\PersonaController;
use App\Http\Middleware\Autenticacion;
use Illuminate\Support\Facades\Auth;

Route::get('/login', function () {
    return view('login'); });
Route::post('/login', [UserController::class, "Login"]);

Route::middleware(Autenticacion::class)->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        return redirect('/login');
    })->name('logout');

    Route::prefix('posts')->group(function () {
        Route::get("/listar", [PostController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('posts.insertar');
        });

        Route::post('/insertar', [PostController::class, 'insertar']);

        Route::get('/modificar/{id}', [PostController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [PostController::class, 'modificar']);

        Route::get('/eliminar/{id}', [PostController::class, 'eliminar']);
    });

    Route::prefix('comentarios')->group(function () {
        Route::get("/listar", [ComentarioController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('comentarios.insertar');
        });

        Route::post('/insertar', [ComentarioController::class, 'insertar']);

        Route::get('/modificar/{id}', [ComentarioController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [ComentarioController::class, 'modificar']);

        Route::get('/eliminar/{id}', [ComentarioController::class, 'eliminar']);
    });

    Route::prefix('upvotes')->group(function () {
        Route::get("/listar", [UpvoteController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('upvotes.insertar');
        });

        Route::post('/insertar', [UpvoteController::class, 'insertar']);

        Route::get('/modificar/{id}', [UpvoteController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [UpvoteController::class, 'modificar']);

        Route::get('/eliminar/{id}', [UpvoteController::class, 'eliminar']);
    });

    Route::prefix('grupos')->group(function () {
        Route::get("/listar", [GrupoController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('grupos.insertar');
        });

        Route::post('/insertar', [GrupoController::class, 'insertar']);

        Route::get('/modificar/{id}', [GrupoController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [GrupoController::class, 'modificar']);

        Route::get('/eliminar/{id}', [GrupoController::class, 'eliminar']);
    });

    Route::prefix('roles')->group(function () {
        Route::get("/listar", [RolController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('roles.insertar');
        });

        Route::post('/insertar', [RolController::class, 'insertar']);

        Route::get('/modificar/{id}', [RolController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [RolController::class, 'modificar']);

        Route::get('/eliminar/{id}', [RolController::class, 'eliminar']);
    });

    Route::prefix('personaGrupos')->group(function () {
        Route::get("/listar", [PersonaGrupoController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('personaGrupos.insertar');
        });

        Route::post('/insertar', [PersonaGrupoController::class, 'insertar']);

        Route::get('/modificar/{persona_id}/{grupo_id}', [PersonaGrupoController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [PersonaGrupoController::class, 'modificar']);

        Route::get('/eliminar/{persona_id}/{grupo_id}', [PersonaGrupoController::class, 'eliminar']);
    });

    Route::prefix('personas')->group(function () {
        Route::get("/listar", [PersonaController::class, 'listar']);

        Route::get('/insertar', function () {
            return view('personas.insertar');
        });

        Route::post('/insertar', [PersonaController::class, 'insertar']);

        Route::get('/modificar/{id}', [PersonaController::class, 'mostrarFormularioDeEdicion']);
        Route::post('/modificar', [PersonaController::class, 'modificar']);

        Route::get('/eliminar/{id}', [PersonaController::class, 'eliminar']);
    });
});



