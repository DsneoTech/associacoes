<?php

namespace App\Repositories;

use App\Models\Pessoa;
use App\Models\Usuario;

class PerfilRepository
{
    /**
     * Dados do usuário logado (pessoa/getone do sistema antigo),
     * para pessoa física ou jurídica.
     */
    public function find(int $idPessoa)
    {
        return Pessoa::query()
            ->leftJoin('tb_PessoaF', 'tb_PessoaF.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_PessoaJ', 'tb_PessoaJ.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_Usuario', 'tb_Usuario.idPessoa', '=', 'tb_Pessoa.idPessoa')
            ->leftJoin('tb_Cidade', 'tb_Cidade.idCidade', '=', 'tb_Pessoa.idCidade')
            ->leftJoin('tb_Estado', 'tb_Estado.idEstado', '=', 'tb_Cidade.idEstado')
            ->leftJoin('tb_TipoPermissao', 'tb_TipoPermissao.idTipoPermissao', '=', 'tb_Pessoa.idTipoPermissao')
            ->where('tb_Pessoa.idPessoa', $idPessoa)
            ->select([
                'tb_Pessoa.idPessoa as id',
                'tb_Pessoa.Nome as firstname',
                'tb_Pessoa.TipoPessoa as typeperson',
                'tb_Pessoa.Endereco as address',
                'tb_Pessoa.Bairro as district',
                'tb_Pessoa.Numero as number',
                'tb_Pessoa.Complemento as complement',
                'tb_Pessoa.CEP as cep',
                'tb_Cidade.Nome as cityname',
                'tb_Estado.Nome as statename',
                'tb_TipoPermissao.Descricao as permissionname',
                'tb_PessoaF.Sobrenome as lastname',
                'tb_PessoaF.Cpf as cpf',
                'tb_PessoaF.Rg as rg',
                'tb_PessoaJ.RazaoSocial as rs',
                'tb_PessoaJ.Cnpj as cnpj',
                'tb_Usuario.Email as email',
            ])
            ->first();
    }

    public function getPasswordHash(int $idPessoa): ?string
    {
        return Usuario::where('idPessoa', $idPessoa)->value('Senha');
    }

    public function updatePassword(int $idPessoa, string $hash): bool
    {
        return Usuario::where('idPessoa', $idPessoa)
            ->update(['Senha' => $hash]) > 0;
    }
}
