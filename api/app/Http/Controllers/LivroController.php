<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    public function index()
    {
        return $this->resposta('Lista de livros.', Livro::orderBy('titulo')->get());
    }

    public function store(Request $request)
    {
        $livro = Livro::create($this->validar($request));

        return $this->resposta('Livro cadastrado com sucesso.', $livro, 201);
    }

    public function show(Livro $livro)
    {
        return $this->resposta('Livro encontrado.', $livro->load('emprestimos'));
    }

    public function update(Request $request, Livro $livro)
    {
        $livro->update($this->validar($request));

        return $this->resposta('Livro atualizado com sucesso.', $livro);
    }

    public function destroy(Livro $livro)
    {
        if ($livro->emprestimos()->exists()) {
            return $this->resposta('Este livro possui empréstimos e não pode ser excluído.', null, 409);
        }

        $livro->delete();

        return $this->resposta('Livro excluído com sucesso.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'titulo' => 'required|string|max:150',
            'autor' => 'required|string|min:3|max:100',
            'ano' => 'required|integer|between:1450,' . date('Y'),
        ]);
    }
}
