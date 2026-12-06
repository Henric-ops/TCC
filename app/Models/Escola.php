<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escola extends Model
{
    protected $fillable = ['nome', 'cnpj', 'endereco', 'telefone', 'email'];

    // Professores que atuam na escola (tabela escola_professor)
    public function professores()
    {
        return $this->belongsToMany(User::class, 'escola_professor', 'escola_id', 'usuario_id');
    }

    public function alunos()
    {
        return $this->hasMany(Aluno::class);
    }

    public function turmas()
    {
        return $this->hasMany(Turma::class);
    }
}