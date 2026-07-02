<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $table = 'tb_Estado';
    protected $primaryKey = 'idEstado';

    public $timestamps = false;

    protected $fillable = [
        'nome',
        'uf',
        'idPais',
    ];

    public function cities()
    {
        return $this->hasMany(Cidade::class, 'idEstado', 'idEstado');
    }
}