<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sinistro extends Model
{
    protected $table = 'tb_Sinistro';
    protected $primaryKey = 'idSinistro';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'TipoSinistro',
        'Status',
        'DataSinistro',
        'DataI',
        'DataF',
    ];

    public function pessoa()
    {
        return $this->belongsTo(
            Pessoa::class,
            'idPessoa',
            'idPessoa'
        );
    }

    public function veiculos()
    {
        return $this->hasMany(
            SinistroVeiculo::class,
            'idSinistro',
            'idSinistro'
        );
    }
}
