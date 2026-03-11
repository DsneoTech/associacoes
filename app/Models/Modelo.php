<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{

    protected $table = 'tb_ModeloVeiculo';

    protected $primaryKey = 'idModeloVeiculo';

    public $timestamps = false;

    protected $fillable = [
        'Descricao',
        'idMarcaVeiculo',
        'Status'
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class,'idMarcaVeiculo','idMarcaVeiculo');
    }

}