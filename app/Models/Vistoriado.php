<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vistoriado extends Model
{
    protected $table = 'tb_Vistoriado';
    protected $primaryKey = 'idVistoriado';

    public $timestamps = false;

    protected $fillable = [
        'idVistoria',
        'idItemVistoria',
        'Checado',
        'idOpcao',
        'Valor',
        'Tipo',
    ];

    protected $casts = [
        'Checado' => 'boolean',
    ];

    public function vistoria()
    {
        return $this->belongsTo(
            Vistoria::class,
            'idVistoria',
            'idVistoria'
        );
    }

    public function item()
    {
        return $this->belongsTo(
            ItemVistoria::class,
            'idItemVistoria',
            'idItemVistoria'
        );
    }

    public function opcao()
    {
        return $this->belongsTo(
            OpcaoItem::class,
            'idOpcao',
            'idOpcao'
        );
    }
}