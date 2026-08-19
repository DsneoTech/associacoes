<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpcaoItem extends Model
{
    protected $table = 'sys_OpcoesItem';
    protected $primaryKey = 'idOpcao';

    public $timestamps = false;
}