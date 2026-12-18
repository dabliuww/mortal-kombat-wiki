
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Favoritos | Mortal Kombat Wiki</title>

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
            max-width: 1200px;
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
            margin-bottom: 40px;
        }

        h2 {
            font-size: 24px;
            margin: 35px 0 20px;
            border-left: 4px solid #d71920;
            padding-left: 12px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 22px;
        }

        .card {
            background: #1d1d1d;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
            transition: .2s;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #d71920;
        }

        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .card-info {
            padding: 16px;
        }

        .card h3 {
            font-size: 18px;
        }

        .vazio {
            background: #1d1d1d;
            border: 1px dashed #444;
            border-radius: 12px;
            padding: 30px;
            color: #aaa;
            text-align: center;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 5%;
            }

            h1 {
                font-size: 28px;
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

        <h1>Meus Favoritos</h1>
        <p class="descricao">
            Seus personagens e jogos favoritos de Mortal Kombat.
        </p>

        <h2>Personagens</h2>

        @if($personagens->isEmpty())
            <div class="vazio">
                Você ainda não favoritou nenhum personagem.
            </div>
        @else
            <div class="grid">
                @foreach($personagens as $personagem)
                    <article class="card">
                        @if($personagem->imagem)
                            <img src="{{ asset($personagem->imagem) }}" alt="{{ $personagem->nome }}">
                        @endif

                        <div class="card-info">
                            <h3>{{ $personagem->nome }}</h3>

                            <a href="{{ $personagem->perfilUrl() }}"
                               style="display:inline-block;margin-top:15px;color:#ff4545;text-decoration:none;font-size:13px;font-weight:bold;">
                                Ver perfil completo
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <h2>Jogos</h2>

        @if($jogos->isEmpty())
            <div class="vazio">
                Você ainda não favoritou nenhum jogo.
            </div>
        @else
            <div class="grid">
                @foreach($jogos as $jogo)
                    <article class="card">
                        @if($jogo->imagem)
                            <img src="{{ asset($jogo->imagem) }}" alt="{{ $jogo->nome }}">
                        @endif

                        <div class="card-info">
                            <h3>{{ $jogo->nome }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

    </main>
</body>
</html>
