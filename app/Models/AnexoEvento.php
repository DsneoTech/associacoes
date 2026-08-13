<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnexoEvento extends Model
{
    protected $table = 'tb_AnexoEvento';
    protected $primaryKey = 'idAnexoEvento';

    public $timestamps = false;

    protected $fillable = [
        'idAndamentoEvento',
        'Tipo',
        'Arquivo',
        'Thumb',
    ];

    public function andamento()
    {
        return $this->belongsTo(
            AndamentoEvento::class,
            'idAndamentoEvento',
            'idAndamentoEvento'
        );
    }
}