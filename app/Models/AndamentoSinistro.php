<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AndamentoSinistro extends Model
{
    protected $table = 'tb_AndamentoSinistro';
    protected $primaryKey = 'idAndamentoSinistro';

    public $timestamps = false;

    protected $fillable = [
        'idSinistro',
        'Data',
        'Descricao',
        'TipoAndamento',
        'Status',
        'Titulo',
    ];

    public function sinistro()
    {
        return $this->belongsTo(
            Sinistro::class,
            'idSinistro',
            'idSinistro'
        );
    }
}
