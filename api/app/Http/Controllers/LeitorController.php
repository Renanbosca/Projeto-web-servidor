<?php

namespace App\Http\Controllers;

use App\Models\Leitor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeitorController extends Controller
{
    public function index()
    {
        return $this->resposta('Lista de leitores.', Leitor::orderBy('nome')->get());
    }

    public function store(Request $request)
    {
        $leitor = Leitor::create($this->validar($request));

        return $this->resposta('Leitor cadastrado com sucesso.', $leitor, 201);
    }

    public function show(Leitor $leitor)
    {
        return $this->resposta('Leitor encontrado.', $leitor->load('emprestimos'));
    }

    public function update(Request $request, Leitor $leitor)
    {
        $leitor->update($this->validar($request, $leitor));

        return $this->resposta('Leitor atualizado com sucesso.', $leitor);
    }

    public function destroy(Leitor $leitor)
    {
        if ($leitor->emprestimos()->exists()) {
            return $this->resposta('Este leitor possui empréstimos e não pode ser excluído.', null, 409);
        }

        $leitor->delete();

        return $this->resposta('Leitor excluído com sucesso.');
    }

    private function validar(Request $request, ?Leitor $leitor = null): array
    {
        // padroniza e-mail e telefone antes de validar
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower($request->input('email'))]);
        }
        if (is_string($request->input('telefone'))) {
            $request->merge(['telefone' => str_replace(['(', ')', '-', ' '], '', $request->input('telefone'))]);
        }

        return $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100', "regex:/^[\p{L} .'-]+$/u"],
            'email' => ['required', 'email', 'max:255', Rule::unique('leitores', 'email')->ignore($leitor)],
            'telefone' => ['required', 'string', 'regex:/^\d{10,11}$/'],
        ]);
    }
}
