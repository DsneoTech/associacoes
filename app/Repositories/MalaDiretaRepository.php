<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class MalaDiretaRepository
{
    /**
     * E-mails dos associados ativos (Email_model->getEmails):
     * login (tb_Usuario) de pessoas ativas com permissão 2 ou 4,
     * mais o primeiro telefone (TipoContato = 1) para quem não tem e-mail.
     */
    public function getAssociates()
    {
        return DB::table('tb_Usuario')
            ->join('tb_Pessoa', 'tb_Pessoa.idPessoa', '=', 'tb_Usuario.idPessoa')
            ->where('tb_Pessoa.Status', 1)
            ->whereIn('tb_Pessoa.idTipoPermissao', [2, 4])
            ->select([
                'tb_Usuario.idPessoa as idperson',
                'tb_Usuario.Email as email',
                'tb_Pessoa.Nome as name',
                DB::raw('(SELECT Sobrenome FROM tb_PessoaF WHERE tb_PessoaF.idPessoa = tb_Usuario.idPessoa LIMIT 1) as lastname'),
                DB::raw('(SELECT RazaoSocial FROM tb_PessoaJ WHERE tb_PessoaJ.idPessoa = tb_Usuario.idPessoa LIMIT 1) as rs'),
                DB::raw('(SELECT Numero FROM tb_Contato WHERE tb_Contato.idPessoa = tb_Usuario.idPessoa AND tb_Contato.TipoContato = 1 ORDER BY tb_Contato.idContato LIMIT 1) as contactnumber'),
                DB::raw('(SELECT Nome FROM tb_Contato WHERE tb_Contato.idPessoa = tb_Usuario.idPessoa AND tb_Contato.TipoContato = 1 ORDER BY tb_Contato.idContato LIMIT 1) as contactname'),
            ])
            ->orderBy('tb_Pessoa.Nome')
            ->get();
    }
}
