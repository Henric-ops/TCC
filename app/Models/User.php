<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;


class User extends Authenticatable
{
    use Notifiable;
    use SoftDeletes;

    protected $table = 'usuarios';
    protected $fillable = ['nome', 'email', 'senha', 'perfil', 'status', 'consentimento_em', 'consentimento_versao'];
    protected $hidden = ['senha'];
    protected $casts = [
        'senha' => 'hashed',
        'consentimento_em' => 'datetime',
        'consentimento_versao' => 'string',
    ];

    public function getAuthPassword()
    {
        return $this->senha;
    }

    // Aceitou a versão atual da Política de Privacidade e do Termo de Consentimento?
    public function consentimentoAtual(): bool
    {
        return $this->consentimento_em !== null
            && $this->consentimento_versao === config('privacidade.versao');
    }

    public function escolas()
    {
        return $this->belongsToMany(
            Escola::class,
            'escola_professor',
            'usuario_id',
            'escola_id'
        );
    }
    public function turmas()
    {
        return $this->belongsToMany(
            Turma::class,
            'turma_professor',
            'usuario_id',
            'turma_id'
        );
    }

    public function alunosResponsavel()
    {
        return $this->belongsToMany(
            Aluno::class,
            'responsavel_aluno',
            'usuario_id',
            'aluno_id'
        )->withPivot('parentesco');
    }

    public function mensagensEnviadas()
    {
        return $this->hasMany(Mensagem::class, 'remetente_id');
    }

    public function mensagensRecebidas()
    {
        return $this->hasMany(Mensagem::class, 'destinatario_id');
    }
}