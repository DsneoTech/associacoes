<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoVeiculo extends Model
{
    protected $table = 'tb_TipoVeiculo';

    protected $primaryKey = 'idTipoVeiculo';

    public $timestamps = false;

    protected $fillable = [
        'Descricao',
        'Status',
    ];
}