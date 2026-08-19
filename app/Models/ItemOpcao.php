<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemOpcao extends Model
{
    protected $table = 'sys_ItemOpcao';

    public $timestamps = false;

    protected $fillable = [
        'idItemVistoria',
        'idOpcao',
    ];
}