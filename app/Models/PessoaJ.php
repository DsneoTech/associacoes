<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PessoaJ extends Model
{
    protected $table = 'tb_PessoaJ';
    protected $primaryKey = 'idPessoaJ';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'RazaoSocial',
        'Cnpj',
        'Ie'
    ];

    public function pessoa()
    {
        return $this->belongsTo(Pessoa::class, 'idPessoa');
    }
}