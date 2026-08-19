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

    public function getActiveForSelect()
    {
        return Pessoa::query()
            ->leftJoin(
                'tb_PessoaF',
                'tb_PessoaF.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->leftJoin(
                'tb_PessoaJ',
                'tb_PessoaJ.idPessoa',
                '=',
                'tb_Pessoa.idPessoa'
            )
            ->where('tb_Pessoa.Status', 1)
            ->select(
                'tb_Pessoa.idPessoa as idperson',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaJ.RazaoSocial as rs'
            )
            ->orderBy('tb_Pessoa.Nome')
            ->get()
            ->map(function ($person) {

                $person->namefull =
                    (string) $person->typeperson === '1'
                        ? trim(
                            ($person->firstname ?? '')
                            . ' '
                            . ($person->lastname ?? '')
                        )
                        : trim(
                            ($person->firstname ?? '')
                            . (
                                $person->rs
                                    ? ' - ' . $person->rs
                                    : ''
                            )
                        );

                return $person;
            });
    }

}