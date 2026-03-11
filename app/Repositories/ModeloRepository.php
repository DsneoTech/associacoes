<?php

namespace App\Repositories;

use App\Models\Modelo;

class ModeloRepository
{

    public function getAll($marca = null)
    {

        $query = Modelo::with('marca')
            ->where('Status',1);

        if($marca){
            $query->where('idMarcaVeiculo',$marca);
        }

        return $query->orderBy('Descricao')->get();
    }

    public function getOne($id)
    {
        return Modelo::with('marca')->find($id);
    }

    public function create($data)
    {
        return Modelo::create($data);
    }

    public function update($data)
    {

        $modelo = Modelo::find($data['idModeloVeiculo']);

        if($modelo){

            $modelo->update([
                'Descricao'=>$data['Descricao'],
                'idMarcaVeiculo'=>$data['idMarcaVeiculo']
            ]);

        }

        return $modelo;
    }

    public function delete($id)
    {
        return Modelo::where('idModeloVeiculo',$id)
            ->update(['Status'=>0]);
    }

    public function undo($id)
    {
        return Modelo::where('idModeloVeiculo',$id)
            ->update(['Status'=>1]);
    }

}