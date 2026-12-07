<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DefaultPmieducarInstituicaoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pmieducar.instituicao')->insert([
            'cod_instituicao' => 1,
            'ref_usuario_cad' => 1,
            'ref_idtlog' => 'Rua',
            'ref_sigla_uf' => 'PE',
            'cep' => 53605095,
            'cidade' => 'Igarassu',
            'bairro' => 'Campina de Feira',
            'logradouro' => 'Rua Maria Hayde',
            'nm_responsavel' => 'Secretaria Municipal de Educação',
            'data_cadastro' => now(),
            'nm_instituicao' => 'Prefeitura Municipal de Igarassu',
        ]);
    }
}
