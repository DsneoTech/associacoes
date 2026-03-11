<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PessoaJF extends Model
{
    protected $table = 'sys_PessoaJF';
    protected $primaryKey = 'idPessoaJF';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'idPessoaF'
    ];
}