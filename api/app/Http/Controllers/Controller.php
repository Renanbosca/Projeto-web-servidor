<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Padrão de resposta JSON de toda a API
    public static function resposta(string $mensagem, mixed $dados = null, int $codigo = 200)
    {
        return response()->json([
            'status' => $codigo < 400 ? 'sucesso' : 'erro',
            'message' => $mensagem,
            'data' => $dados,
        ], $codigo);
    }
}
