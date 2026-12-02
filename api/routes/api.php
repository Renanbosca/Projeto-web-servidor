<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmprestimoController;
use App\Http\Controllers\LeitorController;
use App\Http\Controllers\LivroController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// rotas protegidas: exigem o token no cabeçalho Authorization
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('livros', LivroController::class)->whereNumber('livro');
    Route::apiResource('leitores', LeitorController::class)->parameters(['leitores' => 'leitor'])->whereNumber('leitor');
    Route::apiResource('emprestimos', EmprestimoController::class)->whereNumber('emprestimo');
});
