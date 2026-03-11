<?php

namespace App\Repositories;

use App\Models\Pessoa;
use App\Models\PessoaFisica;
use App\Models\PessoaJuridica;
use Illuminate\Support\Facades\DB;

class PessoaRepository
{

    public function countActive()
    {
        return Pessoa::where('status', 1)->count();
    }

    public function countPF()
    {
        return PessoaFisica::join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaF.idPessoa')
            ->where('tb_Pessoa.status', 1)
            ->count();
    }

    public function countPJ()
    {
        return PessoaJuridica::join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaJ.idPessoa')
            ->where('tb_Pessoa.status', 1)
            ->count();
    }

    public function find($id)
    {
        return Pessoa::with(['pessoaFisica', 'pessoaJuridica'])
            ->find($id);
    }

    public function findByCpf($cpf)
    {
        return PessoaFisica::where('cpf', $cpf)->first();
    }

    public function findByCnpj($cnpj)
    {
        return PessoaJuridica::where('cnpj', $cnpj)->first();
    }

    public function getBirthdaysToday()
    {
        return DB::table('tb_Pessoa')
            ->leftJoin('tb_PessoaF', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaF.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_Pessoa.idPessoa', '=', 'tb_PessoaJ.idPessoa')
            ->leftJoin('tb_Contato', 'tb_Contato.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->select(
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.tipoPessoa as typeperson',
                'tb_PessoaF.nome as firstname',
                'tb_PessoaF.sobrenome as lastname',
                'tb_PessoaJ.razaoSocial as rs',
                'tb_Contato.numero as number'
            )
            ->where(function ($query) {

                $query->whereRaw('DATE_FORMAT(tb_PessoaF.dataNascimento,"%m-%d") = DATE_FORMAT(NOW(),"%m-%d")')
                      ->orWhereRaw('DATE_FORMAT(tb_PessoaJ.dataFundacao,"%m-%d") = DATE_FORMAT(NOW(),"%m-%d")');

            })
            ->get();
    }

}