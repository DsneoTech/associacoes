<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinistroVeiculo extends Model
{
    protected $table = 'sys_SinistroVeiculo';
    protected $primaryKey = 'idSinistroVeiculo';

    public $timestamps = false;

    protected $fillable = [
        'idSinistro',
        'idVeiculo',
        'TipoSinistro',
    ];

    public function sinistro()
    {
        return $this->belongsTo(
            Sinistro::class,
            'idSinistro',
            'idSinistro'
        );
    }

    public function veiculo()
    {
        return $this->belongsTo(
            Veiculo::class,
            'idVeiculo',
            'idVeiculo'
        );
    }
}
