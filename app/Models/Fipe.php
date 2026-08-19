<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fipe extends Model
{
    protected $table = 'tb_Fipe';
    protected $primaryKey = 'idFipe';

    public $timestamps = false;

    protected $fillable = [
        'idVeiculo',
        'CodigoFipe',
        'AnoModelo',
        'Preco',
        'PrecoNoventa',
        'Quota',
        'Referencia',
        'Name',
        'YearModel',
        'Adicional',
        'Marca',
        'UltimaAtualizacao',
    ];

    protected $casts = [
        'Preco' => 'float',
        'PrecoNoventa' => 'float',
        'Quota' => 'integer',
        'Adicional' => 'float',
        'UltimaAtualizacao' => 'date',
    ];

    public function veiculo()
    {
        return $this->belongsTo(
            Veiculo::class,
            'idVeiculo',
            'idVeiculo'
        );
    }
}