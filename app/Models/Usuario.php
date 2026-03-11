<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'tb_Usuario';

    protected $primaryKey = 'idPessoa';

    public $timestamps = false;

    protected $fillable = [
        'Email',
        'Senha',
        'Token',
        'Cpfcnpj',
        'idPessoa'
    ];

    protected $hidden = [
        'Senha'
    ];

    public function getAuthPassword()
    {
        return $this->Senha;
    }

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'idPessoa', 'idPessoa');
    }
}