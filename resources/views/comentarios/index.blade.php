
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Comentários | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #111;
            color: #eee;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            padding: 40px 6%;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .voltar {
            display: inline-block;
            color: #ff4545;
            text-decoration: none;
            margin-bottom: 30px;
            font-weight: bold;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .descricao {
            color: #aaa;
            margin-bottom: 35px;
        }

        .lista {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .card {
            background: #1d1d1d;
            border: 1px solid #333;
            border-left: 4px solid #d71920;
            border-radius: 10px;
            padding: 22px;
            transition: .2s;
        }

        .card:hover {
            border-color: #d71920;
            transform: translateY(-2px);
        }

        .card-topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .tipo {
            color: #ff4545;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .data {
            color: #777;
            font-size: 12px;
        }

        .conteudo {
            color: #eee;
            font-size: 15px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .destino {
            display: inline-block;
            margin-top: 17px;
            color: #ff4545;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .destino:hover {
            color: #ff7777;
        }

        .vazio {
            background: #1d1d1d;
            border: 1px dashed #444;
            border-radius: 12px;
            padding: 35px;
            color: #aaa;
            text-align: center;
            line-height: 1.7;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 5%;
            }

            h1 {
                font-size: 28px;
            }

            .card {
                padding: 17px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>
    <main class="container">

        <a href="{{ route('dashboard') }}" class="voltar">
            ← Voltar ao painel
        </a>

        <h1>Meus Comentários</h1>

        <p class="descricao">
            Acompanhe todos os comentários que você publicou na Mortal Kombat Wiki.
        </p>

        @if($comentarios->isEmpty())

            <div class="vazio">
                Você ainda não publicou nenhum comentário.
                <br>
                Visite as páginas dos personagens e participe da comunidade!
            </div>

        @else

            <section class="lista">

                @foreach($comentarios as $comentario)

                    <article class="card">

                        <div class="card-topo">

                            <span class="tipo">
                                @if($comentario->comentavel instanceof \App\Models\Personagem)
                                    Personagem
                                @elseif($comentario->comentavel instanceof \App\Models\Jogo)
                                    Jogo
                                @elseif($comentario->comentavel instanceof \App\Models\Reino)
                                    Reino
                                @else
                                    Conteúdo
                                @endif
                            </span>

                            <span class="data">
                                {{ $comentario->created_at->format('d/m/Y \à\s H:i') }}
                            </span>

                        </div>

                        <p class="conteudo">
                            {{ $comentario->conteudo }}
                        </p>

                        @if($comentario->comentavel)

                            @php
                                $item = $comentario->comentavel;

                                $link = null;

                                if ($item instanceof \App\Models\Personagem) {
                                    $rotas = [
                                        'Scorpion' => '/personagens/scorpion',
                                        'Sub-Zero' => '/personagens/sub-zero',
                                        'Liu Kang' => '/personagens/liu-kang',
                                        'Raiden' => '/personagens/raiden',
                                        'Johnny Cage' => '/personagens/johnny-cage',
                                        'Kitana' => '/personagens/kitana',
                                        'Mileena' => '/personagens/mileena',
                                        'Kung Lao' => '/personagens/kunglao',
                                        'Rain' => '/personagens/rain',
                                        'Noob Saibot' => '/personagens/noob-saibot',
                                        'Reptile' => '/personagens/reptile',
                                        'Ermac' => '/personagens/ermac',
                                    ];

                                    $link = $item->perfilUrl();
                                }
                            @endphp

                            @if($link)
                                <a href="{{ url($link) }}" class="destino">
                                    Ver página de {{ $item->nome }} →
                                </a>
                            @else
                                <span class="destino">
                                    {{ $item->nome ?? 'Conteúdo relacionado' }}
                                </span>
                            @endif

                        @else

                            <span class="data">
                                O conteúdo relacionado não está mais disponível.
                            </span>

                        @endif

                    </article>

                @endforeach

            </section>

        @endif

    </main>
</body>
</html>
