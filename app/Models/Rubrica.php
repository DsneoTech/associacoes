<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rubrica extends Model
{
    protected $table = 'tb_Rubrica';
    protected $primaryKey = 'idRubrica';

    public $timestamps = false;

    protected $fillable = [
        'Descricao',
        'Status'
    ];

    /*
    |--------------------------------------------------------------------------
    | SCOPES (reaproveitáveis no repository)
    |--------------------------------------------------------------------------
    */

    public function scopeAtivas($query)
    {
        return $query->where('Status', 1);
    }

    public function scopeInativas($query)
    {
        return $query->where('Status', 0);
    }

    public function scopeBuscar($query, $search)
    {
        if (!empty($search)) {
            return $query->where('Descricao', 'like', '%' . $search . '%');
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONAMENTOS
    |--------------------------------------------------------------------------
    */

    public function subrubricas()
    {
        return $this->hasMany(SubRubrica::class, 'idRubrica', 'idRubrica');
    }
}