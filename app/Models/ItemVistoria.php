<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemVistoria extends Model
{
    protected $table = 'sys_ItensVistoria';
    protected $primaryKey = 'idItemVistoria';

    public $timestamps = false;

    public function opcoes()
    {
        return $this->belongsToMany(
            OpcaoItem::class,
            'sys_ItemOpcao',
            'idItemVistoria',
            'idOpcao'
        );
    }
}