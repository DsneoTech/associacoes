<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motorista extends Model
{
    protected $table = 'tb_Motorista';
    protected $primaryKey = 'idMotorista';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'Cnh',
        'Cpf',
        'Sobrenome',
        'idVeiculo',
    ];

    public function person()
    {
        return $this->belongsTo(Pessoa::class, 'idPessoa', 'idPessoa');

    }

    public function contacts()
    {
        return $this->hasMany(Contato::class, 'idPessoa', 'idPessoa');
    }

}