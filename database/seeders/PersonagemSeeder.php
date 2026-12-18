<?php

namespace Database\Seeders;

use App\Models\Personagem;
use Illuminate\Database\Seeder;

class PersonagemSeeder extends Seeder
{
    public function run(): void
    {
        $personagens = [

            [
                'nome' => 'Scorpion',
                'nome_completo' => 'Hanzo Hasashi',
                'imagem' => '/imagens/personagens/scorpion.png',
                'reino' => 'Netherrealm',
                'origem' => 'Japão',
                'historia' => 'Hanzo Hasashi foi um guerreiro do clã Shirai Ryu. Após acontecimentos trágicos, tornou-se Scorpion, um espectro movido pela vingança. Com o passar do tempo, passou a lutar também pela proteção dos reinos.',
                'habilidades' => 'Controle do fogo, manipulação de correntes e habilidades sobrenaturais.',
                'golpes' => 'Lança Kunai, Teleporte e ataques flamejantes.',
                'finalizacoes' => 'Finalizações características envolvendo fogo e sua icônica lança.',
            ],

            [
                'nome' => 'Sub-Zero',
                'nome_completo' => 'Kuai Liang',
                'imagem' => '/imagens/personagens/sub-zero.png',
                'reino' => 'Plano Terreno',
                'origem' => 'China',
                'historia' => 'Kuai Liang é um dos principais guerreiros do clã Lin Kuei. Conhecido por sua disciplina e domínio do gelo, tornou-se um importante líder entre os guerreiros de seu clã.',
                'habilidades' => 'Criocinese, criação de armas de gelo e congelamento.',
                'golpes' => 'Bola de Gelo, Escorregão e Clones de Gelo.',
                'finalizacoes' => 'Finalizações que utilizam sua capacidade de controlar o gelo.',
            ],

            [
                'nome' => 'Liu Kang',
                'nome_completo' => 'Liu Kang',
                'imagem' => '/imagens/personagens/liu-kang.png',
                'reino' => 'Plano Terreno',
                'origem' => 'China',
                'historia' => 'Liu Kang é um guerreiro Shaolin que se destacou como um dos maiores campeões do Mortal Kombat. Sua coragem e determinação foram fundamentais na defesa do Plano Terreno.',
                'habilidades' => 'Controle do fogo, velocidade e artes marciais Shaolin.',
                'golpes' => 'Bicicleta Voadora, Bola de Fogo e Chute Voador.',
                'finalizacoes' => 'Finalizações que combinam artes marciais e poderes flamejantes.',
            ],

            [
                'nome' => 'Raiden',
                'nome_completo' => 'Raiden',
                'imagem' => '/imagens/personagens/raiden.png',
                'reino' => 'Plano Terreno',
                'origem' => 'Reino dos Deuses',
                'historia' => 'Raiden é conhecido como o Deus do Trovão e protetor do Plano Terreno. Ao longo da história, orientou diversos campeões e participou de importantes batalhas pela proteção dos reinos.',
                'habilidades' => 'Controle de raios, teletransporte e manipulação de energia elétrica.',
                'golpes' => 'Raio Elétrico, Torpedo e Teletransporte.',
                'finalizacoes' => 'Finalizações que utilizam seus poderes elétricos.',
            ],

            [
                'nome' => 'Johnny Cage',
                'nome_completo' => 'Jonathan Carlton',
                'imagem' => '/imagens/personagens/johnny-cage.png',
                'reino' => 'Plano Terreno',
                'origem' => 'Estados Unidos',
                'historia' => 'Johnny Cage é um ator de Hollywood e artista marcial que acaba envolvido nos torneios de Mortal Kombat. Apesar de seu jeito brincalhão, demonstra grande coragem e habilidade em combate.',
                'habilidades' => 'Artes marciais, agilidade e energia verde especial.',
                'golpes' => 'Shadow Kick, Bola de Energia e Nut Punch.',
                'finalizacoes' => 'Finalizações que misturam seu estilo de luta e seu humor característico.',
            ],

            [
                'nome' => 'Kitana',
                'nome_completo' => 'Princesa Kitana',
                'imagem' => '/imagens/personagens/kitana.png',
                'reino' => 'Edenia',
                'origem' => 'Edenia',
                'historia' => 'Kitana é uma princesa de Edenia e uma guerreira habilidosa. Sua trajetória é marcada por disputas políticas, lealdade e pela luta para proteger seu povo.',
                'habilidades' => 'Agilidade, artes marciais e domínio de leques de aço.',
                'golpes' => 'Lançamento de Leque, Elevação com Leque e ataques aéreos.',
                'finalizacoes' => 'Finalizações que utilizam seus leques e sua velocidade.',
            ],

            [
                'nome' => 'Mileena',
                'nome_completo' => 'Mileena',
                'imagem' => '/imagens/personagens/mileena.png',
                'reino' => 'Outworld',
                'origem' => 'Outworld',
                'historia' => 'Mileena é uma guerreira conhecida por sua personalidade imprevisível e por sua rivalidade com Kitana. Sua história envolve disputas pelo poder e pelo reconhecimento em Outworld.',
                'habilidades' => 'Agilidade, teletransporte e combate com lâminas sai.',
                'golpes' => 'Rolamento, Teletransporte e ataques com Sai.',
                'finalizacoes' => 'Finalizações que destacam sua velocidade e seu estilo imprevisível.',
            ],

            [
                'nome' => 'Kung Lao',
                'nome_completo' => 'Kung Lao',
                'imagem' => '/imagens/personagens/kung-lao.png',
                'reino' => 'Plano Terreno',
                'origem' => 'China',
                'historia' => 'Kung Lao é um monge Shaolin e descendente do Grande Kung Lao. Reconhecido por sua habilidade e confiança, é um importante aliado de Liu Kang.',
                'habilidades' => 'Artes marciais Shaolin, agilidade e domínio do chapéu de lâmina.',
                'golpes' => 'Arremesso de Chapéu, Teleporte e Giro.',
                'finalizacoes' => 'Finalizações que utilizam seu chapéu característico.',
            ],

            [
                'nome' => 'Rain',
                'nome_completo' => 'Rain',
                'imagem' => '/imagens/personagens/rain.png',
                'reino' => 'Edenia',
                'origem' => 'Edenia',
                'historia' => 'Rain é um guerreiro de origem edênia que possui poderes ligados à água. Ambicioso e habilidoso, busca conquistar influência e reconhecimento entre os reinos.',
                'habilidades' => 'Manipulação da água, criação de portais e controle de energia.',
                'golpes' => 'Esfera de Água, Teletransporte e ataques aquáticos.',
                'finalizacoes' => 'Finalizações que exploram seus poderes de manipulação da água.',
            ],

            [
                'nome' => 'Noob Saibot',
                'nome_completo' => 'Bi-Han',
                'imagem' => '/imagens/personagens/noob-saibot.png',
                'reino' => 'Netherrealm',
                'origem' => 'Plano Terreno',
                'historia' => 'Bi-Han foi o primeiro Sub-Zero. Após sua transformação, passou a ser conhecido como Noob Saibot, uma entidade sombria que controla as sombras e atua nas profundezas do Netherrealm.',
                'habilidades' => 'Manipulação das sombras, teletransporte e criação de duplicatas sombrias.',
                'golpes' => 'Teletransporte Sombrio, Clones de Sombra e ataques de energia escura.',
                'finalizacoes' => 'Finalizações que utilizam suas habilidades sombrias.',
            ],

            [
                'nome' => 'Reptile',
                'nome_completo' => 'Syzoth',
                'imagem' => '/imagens/personagens/reptile.png',
                'reino' => 'Zaterra',
                'origem' => 'Zaterra',
                'historia' => 'Syzoth é um guerreiro sauriano conhecido como Reptile. Sua trajetória está ligada à busca pela sobrevivência de seu povo e à esperança de recuperar seu lar.',
                'habilidades' => 'Camuflagem, ácido, agilidade e transformação.',
                'golpes' => 'Cuspe Ácido, Deslizamento e Camuflagem.',
                'finalizacoes' => 'Finalizações que exploram suas habilidades saurianas.',
            ],

            [
                'nome' => 'Ermac',
                'nome_completo' => 'Ermac',
                'imagem' => '/imagens/personagens/ermac.png',
                'reino' => 'Outworld',
                'origem' => 'Outworld',
                'historia' => 'Ermac é uma entidade formada pela união de inúmeras almas. Ele possui poderes extraordinários e uma ligação complexa com os acontecimentos de Outworld.',
                'habilidades' => 'Telecinese, levitação e manipulação de energia espiritual.',
                'golpes' => 'Telecinese, Levitação e Projeção de Energia.',
                'finalizacoes' => 'Finalizações que utilizam seus poderes telecinéticos e espirituais.',
            ],

        ];

        foreach ($personagens as $dados) {
            Personagem::updateOrCreate(
                ['nome' => $dados['nome']],
                $dados
            );
        }
    }
}
