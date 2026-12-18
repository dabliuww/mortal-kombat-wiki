<?php

namespace Database\Seeders;

use App\Models\Reino;
use Illuminate\Database\Seeder;

class ReinoSeeder extends Seeder
{
    public function run(): void
    {
        $reinos = [
            [
                'nome' => 'Plano Terreno',
                'nome_original' => 'Earthrealm',
                'descricao' => 'O mundo dos humanos. É protegido por divindades como Raiden e por guerreiros que defendem sua população contra ameaças de outras dimensões.',
                'numero' => 1,
            ],
            [
                'nome' => 'Exoterra',
                'nome_original' => 'Outworld',
                'descricao' => 'Um reino vasto, formado por diferentes povos, territórios e culturas. Foi governado por figuras como Onaga e Shao Kahn e possui grande importância nas disputas pelo domínio dos reinos.',
                'numero' => 2,
            ],
            [
                'nome' => 'Submundo',
                'nome_original' => 'Netherrealm',
                'descricao' => 'Uma dimensão sombria associada às almas condenadas e a forças sobrenaturais. Shinnok e Quan Chi estão entre as figuras mais importantes ligadas ao domínio desse reino.',
                'numero' => 3,
            ],
            [
                'nome' => 'Edenia',
                'nome_original' => 'Edenia',
                'descricao' => 'Um reino conhecido por sua beleza, longevidade e desenvolvimento. Foi conquistado por Shao Kahn e possui ligação direta com personagens como Kitana, Sindel e Jade.',
                'numero' => 4,
            ],
            [
                'nome' => 'Reino da Ordem',
                'nome_original' => 'Orderrealm',
                'descricao' => 'Uma dimensão organizada em torno de regras, leis e disciplina. Seus habitantes valorizam a ordem acima de quase qualquer outra coisa.',
                'numero' => 5,
            ],
            [
                'nome' => 'Reino do Caos',
                'nome_original' => 'Chaosrealm',
                'descricao' => 'Uma dimensão em que a desordem e a imprevisibilidade são valorizadas. Seus habitantes rejeitam estruturas rígidas e defendem a liberdade de transformação.',
                'numero' => 6,
            ],
            [
                'nome' => 'Vaeternus',
                'nome_original' => 'Vaeternus',
                'descricao' => 'O reino de origem dos vampiros da franquia. Nitara é uma de suas personagens mais conhecidas e busca proteger seu povo e sua terra.',
                'numero' => 7,
            ],
        ];

        foreach ($reinos as $reino) {
            Reino::updateOrCreate(
                ['numero' => $reino['numero']],
                $reino
            );
        }
    }
}
