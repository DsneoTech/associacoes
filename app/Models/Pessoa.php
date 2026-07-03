<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pessoa extends Model
{
    protected $table = 'tb_Pessoa';
    protected $primaryKey = 'idPessoa';

    public $timestamps = false;

    protected $fillable = [
        'idTipoPermissao',
        'Nome',
        'Endereco',
        'TipoPessoa',
        'Bairro',
        'Numero',
        'Complemento',
        'idCidade',
        'CEP',
        'Status',
        'DataNascimento',
        'DataCadastro',
    ];

    public function motorist()
    {
        return $this->hasOne(Motorista::class, 'idPessoa', 'idPessoa');
    }

    public function contacts()
    {
        return $this->hasMany(Contato::class, 'idPessoa', 'idPessoa');
    }

    public function city()
    {
        return $this->belongsTo(Cidade::class, 'idCidade', 'idCidade');
    }

    public function tipoPermissao()
    {
        return $this->belongsTo(TipoPermissao::class, 'idTipoPermissao', 'idTipoPermissao');
    }

}