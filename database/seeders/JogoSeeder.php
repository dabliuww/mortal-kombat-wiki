<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JogoSeeder extends Seeder
{
    public function run(): void
    {
        $jogos = [
            [
                'nome' => 'Mortal Kombat',
                'ano' => 1992,
                'descricao' => 'O início da lendária franquia de luta que apresentou o torneio Mortal Kombat ao mundo.',
                'imagem' => 'https://images.launchbox-app.com/2728ab6d-8959-4a7d-82a4-e20b4fa67534.jpg',
            ],
            [
                'nome' => 'Mortal Kombat II',
                'ano' => 1993,
                'descricao' => 'O torneio continua em Outworld, com novos guerreiros e desafios ainda maiores.',
                'imagem' => 'https://images.launchbox-app.com/r2_82b7b02c-8c4c-4028-b1ec-928fb4487b4f.png',
            ],
            [
                'nome' => 'Mortal Kombat 3',
                'ano' => 1995,
                'descricao' => 'Shao Kahn ameaça o Plano Terreno em uma nova batalha pela sobrevivência.',
                'imagem' => 'https://images.launchbox-app.com/r2_32e48d76-9d7f-4b59-81df-a3d6e08823e7.jpg',
            ],
            [
                'nome' => 'Mortal Kombat 4',
                'ano' => 1997,
                'descricao' => 'A franquia chega ao combate tridimensional com novos desafios e ameaças.',
                'imagem' => 'https://images.launchbox-app.com/r2_1bb2b36e-4f75-4b48-b5eb-dca0b4d5994d.png',
            ],
            [
                'nome' => 'Mortal Kombat: Deception',
                'ano' => 2004,
                'descricao' => 'Uma nova ameaça surge enquanto os reinos enfrentam consequências devastadoras.',
                'imagem' => 'https://pics.filmaffinity.com/mortal_kombat_deception-821411114-large.jpg',
            ],
            [
                'nome' => 'Mortal Kombat (2011)',
                'ano' => 2011,
                'descricao' => 'Uma nova versão dos acontecimentos clássicos reinicia a história da franquia.',
                'imagem' => 'https://vignette.wikia.nocookie.net/gamingdatabase/images/6/6d/Boxart_mortalkombat9.jpg/revision/latest?cb=20150421170117',
            ],
            [
                'nome' => 'Mortal Kombat X',
                'ano' => 2015,
                'descricao' => 'Uma nova geração de guerreiros surge em meio aos conflitos entre os reinos.',
                'imagem' => 'https://images.launchbox-app.com/95363376-f37f-4b05-b8a1-a4bf6e4d0d9f.jpg',
            ],
            [
                'nome' => 'Mortal Kombat 11',
                'ano' => 2019,
                'descricao' => 'Kronika altera o equilíbrio do tempo e coloca o destino dos reinos em risco.',
                'imagem' => 'https://images.launchbox-app.com/16f14e04-c181-411a-91a5-29d18d94954f.jpg',
            ],
            [
                'nome' => 'Mortal Kombat 1',
                'ano' => 2023,
                'descricao' => 'Uma nova era começa sob a visão de Liu Kang, com uma realidade completamente diferente.',
                'imagem' => 'https://images.launchbox-app.com/2211381c-8091-42b5-8b94-a761a28e2528.jpg',
            ],
        ];

        foreach ($jogos as $jogo) {
            DB::table('jogos')->updateOrInsert(
                ['nome' => $jogo['nome']],
                $jogo
            );
        }
    }
}
