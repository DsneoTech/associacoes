<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubRubrica extends Model
{
    protected $table = 'tb_SubRubrica';
    protected $primaryKey = 'idSubRubrica';

    public $timestamps = false;

    protected $fillable = [
        'idRubrica',
        'descricao',
        'Status',
        'idPessoa'
    ];

    public function rubrica()
    {
        return $this->belongsTo(Rubrica::class, 'idRubrica');
    }
}