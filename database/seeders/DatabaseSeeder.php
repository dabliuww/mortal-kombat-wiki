<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(
            database_path('seeders/wiki-conteudo.json')
        );

        if ($json === false) {
            throw new \RuntimeException(
                'Nao foi possivel ler o arquivo de conteudo da Wiki.'
            );
        }

        $dados = json_decode(
            $json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        DB::transaction(function () use ($dados) {
            foreach (['personagens', 'jogos', 'reinos'] as $tabela) {
                foreach ($dados[$tabela] as $registro) {
                    DB::table($tabela)->updateOrInsert(
                        ['id' => $registro['id']],
                        $registro
                    );
                }
            }
        });
    }
}
