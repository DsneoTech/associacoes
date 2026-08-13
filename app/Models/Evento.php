<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'tb_Evento';
    protected $primaryKey = 'idEvento';

    public $timestamps = false;

    protected $fillable = [
        'Titulo',
        'TipoEvento',
        'DataEvento',
        'DataI',
        'DataF',
        'Status',
        'idPessoa',
        'Responsavel',
    ];

    public function pessoa()
    {
        return $this->belongsTo(
            Pessoa::class,
            'idPessoa',
            'idPessoa'
        );
    }

    public function andamentos()
    {
        return $this->hasMany(
            AndamentoEvento::class,
            'idEvento',
            'idEvento'
        );
    }
}