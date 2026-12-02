<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    const LIMITE_EMPRESTIMOS_POR_LEITOR = 3;
    const PRAZO_MAXIMO_DIAS = 30;

    protected $table = 'emprestimos';

    protected $fillable = ['livro_id', 'leitor_id', 'data_emprestimo', 'data_prevista', 'data_devolucao'];

    protected $appends = ['status'];

    protected function casts(): array
    {
        return [
            'data_emprestimo' => 'date:Y-m-d',
            'data_prevista' => 'date:Y-m-d',
            'data_devolucao' => 'date:Y-m-d',
        ];
    }

    public function livro()
    {
        return $this->belongsTo(Livro::class);
    }

    public function leitor()
    {
        return $this->belongsTo(Leitor::class);
    }

    public function getStatusAttribute(): string
    {
        if ($this->data_devolucao !== null) {
            return 'devolvido';
        }

        return $this->data_prevista->lt(today()) ? 'atrasado' : 'em_dia';
    }
}
