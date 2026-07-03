<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPermissao extends Model
{
    protected $table = 'tb_TipoPermissao';
    protected $primaryKey = 'idTipoPermissao';

    public $timestamps = false;

    protected $fillable = [
        'Descricao',
    ];
}