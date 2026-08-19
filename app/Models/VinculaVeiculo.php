<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VinculaVeiculo extends Model
{
    protected $table = 'tb_VinculaVeiculo';
    protected $primaryKey = 'idVinculaVeiculo';

    public $timestamps = false;

    protected $fillable = [
        'idPrincipal',
        'idAnexo',
    ];

    public function principal()
    {
        return $this->belongsTo(
            Veiculo::class,
            'idPrincipal',
            'idVeiculo'
        );
    }

    public function anexo()
    {
        return $this->belongsTo(
            Veiculo::class,
            'idAnexo',
            'idVeiculo'
        );
    }
}