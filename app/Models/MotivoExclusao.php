<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MotivoExclusao extends Model
{
    protected $table = 'tb_MotivoExclusao';
    protected $primaryKey = 'idMotivoExclusao';

    public $timestamps = false;

    protected $fillable = [
        'idTipoExclusao',
        'descricao',
        'data',
        'tipo',
        'status',
    ];
}