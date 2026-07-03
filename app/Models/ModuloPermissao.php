<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloPermissao extends Model
{
    protected $table = 'sys_ModuloPermissao';
    protected $primaryKey = 'idModuloPermissao';

    public $timestamps = false;

    protected $fillable = [
        'MenuRaiz',
        'SubMenu',
        'Link',
        'Metodo',
        'Http',
        'Visivel',
        'Ordem',
    ];
}