<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimento extends Model
{
    protected $table = 'tb_Movimento';
    protected $primaryKey = 'idMovimento';

    public $timestamps = false;

    protected $fillable = [
        'Descricao',
        'Habilitado',
        'Status',
    ];
}