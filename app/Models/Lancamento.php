<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lancamento extends Model
{
    protected $table = 'tb_Lancamentos';
    protected $primaryKey = 'idLancamentos';

    public $timestamps = false;

    protected $fillable = [
        'DescricaoGeral',
        'DataLancamento',
        'TipoLancamento',
        'Status',
    ];

    public function itens()
    {
        return $this->hasMany(
            ItemLancamento::class,
            'idLancamentos',
            'idLancamentos'
        );
    }
}
