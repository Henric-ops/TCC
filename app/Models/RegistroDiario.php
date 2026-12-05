<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Aluno;
use App\Models\RegistroAlimentacao;
use App\Models\RegistroSono;
use App\Models\RegistroFralda;
use App\Models\RegistroLiquido;
use Illuminate\Support\Carbon;

class RegistroDiario extends Model
{
    // Por quantos dias o professor pode registrar/alterar um registro. Admin não tem limite.
    public const JANELA_PROFESSOR_DIAS = 7;

    protected $fillable = ['aluno_id', 'professor_id', 'data', 'observacao'];

    protected $casts = ['data' => 'date'];

    public function aluno()
    {
        return $this->belongsTo(Aluno::class)->withTrashed();
    }

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id')->withTrashed();
    }

    public function alimentacoes()
    {
        return $this->hasMany(RegistroAlimentacao::class, 'registro_id');
    }

    public function sono()
    {
        return $this->hasOne(RegistroSono::class, 'registro_id');
    }

    public function fraldas()
    {
        return $this->hasMany(RegistroFralda::class, 'registro_id');
    }

    public function liquidos()
    {
        return $this->hasMany(RegistroLiquido::class, 'registro_id');
    }

    // Admin altera qualquer registro. Professor altera só os próprios, dentro da janela de dias.
    public function editavelPor(User $user): bool
    {
        if ($user->perfil === 'admin') {
            return true;
        }

        if (
            $user->perfil !== 'professor'
            || $this->professor_id !== $user->id
            || !$this->getAttribute('data')
        ) {
            return false;
        }

        $hoje = today();
        $data = Carbon::parse($this->getAttribute('data'));

        return $data->greaterThanOrEqualTo($hoje->copy()->subDays(self::JANELA_PROFESSOR_DIAS))
            && $data->lessThanOrEqualTo($hoje);
    }
}