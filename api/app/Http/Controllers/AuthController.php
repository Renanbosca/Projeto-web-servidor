<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $usuario = User::create($dados);
        $token = $usuario->createToken('api')->plainTextToken;

        return $this->resposta('Usuário cadastrado com sucesso.', ['usuario' => $usuario, 'token' => $token], 201);
    }

    public function login(Request $request)
    {
        $dados = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $usuario = User::where('email', $dados['email'])->first();

        if (! $usuario || ! Hash::check($dados['password'], $usuario->password)) {
            return $this->resposta('E-mail ou senha incorretos.', null, 401);
        }

        $token = $usuario->createToken('api')->plainTextToken;

        return $this->resposta('Login realizado com sucesso.', ['usuario' => $usuario, 'token' => $token]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->resposta('Logout realizado com sucesso.');
    }
}
