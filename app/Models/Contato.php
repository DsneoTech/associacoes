<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contato extends Model
{
    protected $table = 'tb_Contato';
    protected $primaryKey = 'idContato';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'TipoContato',
        'TipoTelefone',
        'Numero',
        'Observacao',
        'Nome',
        'CargoFuncao',
        'Email',
    ];

    public function person()
    {
        return $this->belongsTo(Pessoa::class, 'idPessoa', 'idPessoa');
    }

}