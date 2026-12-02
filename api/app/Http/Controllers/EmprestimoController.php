<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Leitor;
use App\Models\Livro;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    public function index()
    {
        $emprestimos = Emprestimo::with(['livro', 'leitor'])->orderBy('data_prevista')->get();

        return $this->resposta('Lista de empréstimos.', $emprestimos);
    }

    public function store(Request $request)
    {
        $limite = today()->addDays(Emprestimo::PRAZO_MAXIMO_DIAS)->toDateString();

        $dados = $request->validate([
            'livro_id' => 'required|integer|exists:livros,id',
            'leitor_id' => 'required|integer|exists:leitores,id',
            'data_prevista' => "required|date_format:Y-m-d|after_or_equal:today|before_or_equal:$limite",
        ]);

        $livro = Livro::find($dados['livro_id']);
        $leitor = Leitor::find($dados['leitor_id']);

        if ($livro->emprestimos()->whereNull('data_devolucao')->exists()) {
            return $this->resposta('O livro já está emprestado.', null, 409);
        }

        $ativos = $leitor->emprestimos()->whereNull('data_devolucao')->get();

        if ($ativos->contains('status', 'atrasado')) {
            return $this->resposta('O leitor tem empréstimos em atraso.', null, 409);
        }

        if ($ativos->count() >= Emprestimo::LIMITE_EMPRESTIMOS_POR_LEITOR) {
            return $this->resposta('O leitor já atingiu o limite máximo de livros.', null, 409);
        }

        $dados['data_emprestimo'] = today()->toDateString();
        $emprestimo = Emprestimo::create($dados);

        return $this->resposta('Empréstimo registrado com sucesso.', $emprestimo->load(['livro', 'leitor']), 201);
    }

    public function show(Emprestimo $emprestimo)
    {
        return $this->resposta('Empréstimo encontrado.', $emprestimo->load(['livro', 'leitor']));
    }

    // Registra a devolução ou altera a data prevista
    public function update(Request $request, Emprestimo $emprestimo)
    {
        if ($emprestimo->data_devolucao !== null) {
            return $this->resposta('A devolução já foi registrada.', null, 409);
        }

        $inicio = $emprestimo->data_emprestimo->toDateString();
        $limite = $emprestimo->data_emprestimo->copy()->addDays(Emprestimo::PRAZO_MAXIMO_DIAS)->toDateString();

        $dados = $request->validate([
            'data_prevista' => "required_without:data_devolucao|date_format:Y-m-d|after_or_equal:today|before_or_equal:$limite",
            'data_devolucao' => "required_without:data_prevista|date_format:Y-m-d|after_or_equal:$inicio|before_or_equal:today",
        ]);

        $emprestimo->update($dados);

        return $this->resposta('Empréstimo atualizado com sucesso.', $emprestimo->load(['livro', 'leitor']));
    }

    public function destroy(Emprestimo $emprestimo)
    {
        if ($emprestimo->data_devolucao === null) {
            return $this->resposta('Registre a devolução antes de excluir o empréstimo.', null, 409);
        }

        $emprestimo->delete();

        return $this->resposta('Empréstimo excluído com sucesso.');
    }
}
