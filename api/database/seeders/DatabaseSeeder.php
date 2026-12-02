<?php

namespace Database\Seeders;

use App\Models\Emprestimo;
use App\Models\Leitor;
use App\Models\Livro;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Dados de teste
    public function run(): void
    {
        User::create(['name' => 'Usuario Teste', 'email' => 'teste@biblioteca.com', 'password' => 'senha123']);

        Livro::create(['titulo' => 'Dom Casmurro', 'autor' => 'Machado de Assis', 'ano' => 1899]);
        Livro::create(['titulo' => 'O Senhor dos Anéis', 'autor' => 'J.R.R. Tolkien', 'ano' => 1954]);
        Livro::create(['titulo' => 'Código Limpo', 'autor' => 'Robert C. Martin', 'ano' => 2007]);

        Leitor::create(['nome' => 'João Silva', 'email' => 'joao.silva@email.com', 'telefone' => '42999991111']);
        Leitor::create(['nome' => 'Maria Oliveira', 'email' => 'maria.oliveira@email.com', 'telefone' => '42988882222']);
        Leitor::create(['nome' => 'Carlos Santos', 'email' => 'carlos.santos@email.com', 'telefone' => '42977773333']);

        // um empréstimo devolvido e um em andamento
        Emprestimo::create([
            'livro_id' => 1,
            'leitor_id' => 2,
            'data_emprestimo' => today()->subDays(20),
            'data_prevista' => today()->subDays(6),
            'data_devolucao' => today()->subDays(8),
        ]);
        Emprestimo::create([
            'livro_id' => 2,
            'leitor_id' => 1,
            'data_emprestimo' => today(),
            'data_prevista' => today()->addDays(7),
        ]);
    }
}
