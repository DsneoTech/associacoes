<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AndamentoEvento extends Model
{
    protected $table = 'tb_AndamentoEvento';
    protected $primaryKey = 'idAndamentoEvento';

    public $timestamps = false;

    protected $fillable = [
        'idEvento',
        'Titulo',
        'Descricao',
        'Data',
        'TipoAndamento',
        'Status',
    ];

    public function evento()
    {
        return $this->belongsTo(
            Evento::class,
            'idEvento',
            'idEvento'
        );
    }

    public function anexos()
    {
        return $this->hasMany(
            AnexoEvento::class,
            'idAndamentoEvento',
            'idAndamentoEvento'
        );
    }
}