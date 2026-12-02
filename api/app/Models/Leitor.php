<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leitor extends Model
{
    // o plural automático do Laravel seria "leitors"
    protected $table = 'leitores';

    protected $fillable = ['nome', 'email', 'telefone'];

    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class);
    }
}
