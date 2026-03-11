<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    protected $table = 'tb_Pessoa';
    protected $primaryKey = 'idPessoa';

    public $timestamps = false;

    protected $fillable = [
        'Nome',
        'Status',
        'TipoPessoa',
        'idTipoPermissao'
    ];

    public function pessoaF()
    {
        return $this->hasOne(PessoaF::class, 'idPessoa');
    }

    public function pessoaJ()
    {
        return $this->hasOne(PessoaJ::class, 'idPessoa');
    }
}