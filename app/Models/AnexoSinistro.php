<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnexoSinistro extends Model
{
    protected $table = 'tb_AnexoSinistro';
    protected $primaryKey = 'idAnexoSinistro';

    public $timestamps = false;

    protected $fillable = [
        'idAndamentoSinistro',
        'Tipo',
        'Arquivo',
        'Thumb',
    ];

    public function andamento()
    {
        return $this->belongsTo(
            AndamentoSinistro::class,
            'idAndamentoSinistro',
            'idAndamentoSinistro'
        );
    }
}
