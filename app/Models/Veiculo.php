<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $table = 'tb_Veiculo';
    protected $primaryKey = 'idVeiculo';

    public $timestamps = false;

    protected $fillable = [
        'idTipoVeiculo',
        'idModeloVeiculo',
        'Combustivel',
        'Placa',
        'CategoriaPlaca',
        'NomeDut',
        'NumeroDut',
        'CpfCnpjDut',
        'Chassi',
        'Renavan',
        'Cor',
        'QtdePortas',
        'Capacidade',
        'idCidade',
        'NumeroMotor',
        'MarcaCarroceria',
        'TipoCarroceria',
        'MaterialCarroceria',
        'NumeroCarroceria',
        'idPessoa',
        'Status',
        'NumeroCambio',
        'TipoCambio',
        'BombaInjetora',
        'Cilindros',
        'VeiculoTransformado',
        'QtdeMarchas',
        'Obs',
        'NumeroDocumento',
        'Mensalidade',
        'Valor',
        'Quota',
        'AnoFabricacao',
        'AnoModelo',
        'NumeroAdesivo',
        'DataCadastro',
        'Cover',
        'Rastreamento',
        'TaxaAdministrativa',
        'NumeroDiferencial',
        'VeiculoComBloqueador',
        'CabineMarcada',
    ];

    protected $casts = [
        'Combustivel' => 'integer',
        'QtdePortas' => 'integer',
        'TipoCarroceria' => 'integer',
        'MaterialCarroceria' => 'integer',
        'TipoCambio' => 'integer',
        'Cilindros' => 'integer',
        'QtdeMarchas' => 'integer',
        'Quota' => 'integer',
        'NumeroAdesivo' => 'integer',
        'Status' => 'integer',

        'Cover' => 'boolean',
        'Rastreamento' => 'boolean',
        'VeiculoComBloqueador' => 'boolean',
        'CabineMarcada' => 'boolean',

        'Mensalidade' => 'float',
        'Valor' => 'float',
        'TaxaAdministrativa' => 'float',

        'DataCadastro' => 'date',
    ];

    public function pessoa()
    {
        return $this->belongsTo(
            Pessoa::class,
            'idPessoa',
            'idPessoa'
        );
    }

    public function cidade()
    {
        return $this->belongsTo(
            Cidade::class,
            'idCidade',
            'idCidade'
        );
    }

    public function tipoVeiculo()
    {
        return $this->belongsTo(
            TipoVeiculo::class,
            'idTipoVeiculo',
            'idTipoVeiculo'
        );
    }

    public function modeloVeiculo()
    {
        return $this->belongsTo(
            ModeloVeiculo::class,
            'idModeloVeiculo',
            'idModeloVeiculo'
        );
    }

    public function motorista()
    {
        return $this->hasOne(
            Motorista::class,
            'idVeiculo',
            'idVeiculo'
        );
    }

    public function fipe()
    {
        return $this->hasOne(
            Fipe::class,
            'idVeiculo',
            'idVeiculo'
        );
    }

    public function veiculosAnexos()
    {
        return $this->belongsToMany(
            Veiculo::class,
            'tb_VinculaVeiculo',
            'idPrincipal',
            'idAnexo'
        );
    }

    public function veiculosPrincipais()
    {
        return $this->belongsToMany(
            Veiculo::class,
            'tb_VinculaVeiculo',
            'idAnexo',
            'idPrincipal'
        );
    }
}