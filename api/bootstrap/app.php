<?php

use App\Http\Controllers\Controller;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // erros no mesmo padrão de resposta da API
        $exceptions->render(function (ValidationException $e) {
            return Controller::resposta('Dados inválidos.', $e->errors(), 422);
        });

        $exceptions->render(function (AuthenticationException $e) {
            return Controller::resposta('Não autenticado. Envie um token válido.', null, 401);
        });

        $exceptions->render(function (HttpException $e) {
            $mensagem = match ($e->getStatusCode()) {
                404 => 'Registro ou rota não encontrada.',
                405 => 'Método não permitido para esta rota.',
                default => 'Não foi possível processar a requisição.',
            };

            return Controller::resposta($mensagem, null, $e->getStatusCode());
        });
    })->create();
