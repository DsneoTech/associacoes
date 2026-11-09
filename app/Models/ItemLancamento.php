<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemLancamento extends Model
{
    protected $table = 'tb_ItensLancamento';
    protected $primaryKey = 'idItensLancamento';

    public $timestamps = false;

    protected $fillable = [
        'idLancamentos',
        'idSubRubrica',
        'Valor',
        'SituacaoItem',
        'DataVencimento',
        'DataQuitacao',
        'Multa',
        'Desconto',
        'Observacao',
        'Status',
        'NumeroPagamento',
        'idMovimento',
        'idNossoNumero',
    ];

    public function lancamento()
    {
        return $this->belongsTo(
            Lancamento::class,
            'idLancamentos',
            'idLancamentos'
        );
    }

    public function subRubrica()
    {
        return $this->belongsTo(
            SubRubrica::class,
            'idSubRubrica',
            'idSubRubrica'
        );
    }
}
