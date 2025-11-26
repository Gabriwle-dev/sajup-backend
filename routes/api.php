<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CasoController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\GrupoAlunoController;

// Login público
Route::post('login', [UsuarioController::class, 'login']);

// Criar o primeiro usuário (admin)
Route::post('usuarios', [UsuarioController::class, 'store']); // <- fora do sanctum

Route::middleware('auth:sanctum')->group(function () {

    /** Usuários */
    Route::get('usuarios', [UsuarioController::class, 'index']);
    Route::get('usuarios/{usuario}', [UsuarioController::class, 'show']);
    Route::put('usuarios/{usuario}', [UsuarioController::class, 'update']);
    Route::delete('usuarios/{usuario}', [UsuarioController::class, 'destroy']);

    Route::post('logout', [UsuarioController::class, 'logout']);

    /** Clientes */
    Route::apiResource('clientes', ClienteController::class);

    /** Casos */
    Route::apiResource('casos', CasoController::class);

    /** Documentos */
    Route::get('documentos', [DocumentoController::class, 'index']);
    Route::post('documentos', [DocumentoController::class, 'store']);
    Route::get('documentos/{documento}', [DocumentoController::class, 'show']);
    Route::delete('documentos/{documento}', [DocumentoController::class, 'destroy']);

    /** Grupos */
    Route::apiResource('grupos', GrupoController::class);

    Route::post('grupos/{grupo}/add-aluno', [GrupoController::class, 'addAluno']);
    Route::post('grupos/{grupo}/remove-aluno', [GrupoController::class, 'removeAluno']);

    /** Grupo-Alunos */
    Route::apiResource('grupo-alunos', GrupoAlunoController::class);

});
