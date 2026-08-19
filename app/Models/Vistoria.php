<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vistoria extends Model
{
    protected $table = 'tb_Vistoria';
    protected $primaryKey = 'idVistoria';

    public $timestamps = false;

    protected $fillable = [
        'idPessoa',
        'idVeiculo',
        'Data',
        'Tipo',
        'Outro',
        'PreCadastro',
    ];

    protected $casts = [
        'Data' => 'date',
        'Tipo' => 'integer',
        'PreCadastro' => 'integer',
    ];

    public function veiculo()
    {
        return $this->belongsTo(
            Veiculo::class,
            'idVeiculo',
            'idVeiculo'
        );
    }

    public function vistoriador()
    {
        return $this->belongsTo(
            Pessoa::class,
            'idPessoa',
            'idPessoa'
        );
    }

    public function itens()
    {
        return $this->hasMany(
            Vistoriado::class,
            'idVistoria',
            'idVistoria'
        );
    }

    public function fotos()
    {
        return $this->hasMany(
            FotoVistoria::class,
            'idVistoria',
            'idVistoria'
        );
    }
}