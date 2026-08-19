<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoVistoria extends Model
{
    protected $table = 'tb_FotoVistoria';
    protected $primaryKey = 'idFotoVistoria';

    public $timestamps = false;

    protected $fillable = [
        'Url',
        'idVistoria',
        'Thumb',
    ];

    public function vistoria()
    {
        return $this->belongsTo(
            Vistoria::class,
            'idVistoria',
            'idVistoria'
        );
    }
}