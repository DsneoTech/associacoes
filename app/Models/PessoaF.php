<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PessoaF extends Model
{
    protected $table = 'tb_PessoaF';
    protected $primaryKey = 'idPessoaF';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'Sobrenome',
        'Cpf',
        'Rg',
        'Filiacao',
        'EstadoCivil',
        'Naturalidade'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'idPessoa');
    }
}