<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cidade extends Model
{
    protected $table = 'tb_Cidade';
    protected $primaryKey = 'idCidade';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'idEstado',
    ];

    public function state()
    {
        return $this->belongsTo(Estado::class, 'idEstado', 'idEstado');
    }
}