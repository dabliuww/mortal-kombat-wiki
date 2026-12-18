
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Contribuições | Mortal Kombat Wiki</title>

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

        .cabecalho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .descricao {
            color: #aaa;
            line-height: 1.6;
        }

        .botao {
            display: inline-block;
            background: #b51220;
            color: #fff;
            padding: 14px 20px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: .2s;
        }

        .botao:hover {
            background: #d71920;
        }

        .estatisticas {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 35px;
        }

        .estatistica {
            background: #1d1d1d;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 20px;
        }

        .estatistica strong {
            display: block;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .estatistica span {
            color: #aaa;
            font-size: 13px;
        }

        .total {
            color: #eee;
        }

        .pendentes {
            color: #e9b949;
        }

        .aprovadas {
            color: #45c879;
        }

        .recusadas {
            color: #ff4545;
        }

        .lista {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .card {
            background: #1d1d1d;
            border: 1px solid #333;
            border-left: 4px solid #b51220;
            border-radius: 10px;
            padding: 24px;
            transition: .2s;
        }

        .card:hover {
            border-color: #b51220;
        }

        .card-topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .tipo {
            color: #ff4545;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status {
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-pendente {
            background: rgba(233, 185, 73, .12);
            color: #e9b949;
        }

        .status-aprovada {
            background: rgba(69, 200, 121, .12);
            color: #45c879;
        }

        .status-recusada {
            background: rgba(255, 69, 69, .12);
            color: #ff4545;
        }

        .card h2 {
            font-size: 21px;
            margin-bottom: 12px;
            overflow-wrap: anywhere;
        }

        .conteudo {
            color: #bbb;
            font-size: 14px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .data {
            display: block;
            color: #888;
            font-size: 12px;
            margin-top: 18px;
        }

        .resposta {
            margin-top: 20px;
            padding: 16px;
            background: #151515;
            border: 1px solid #333;
            border-radius: 7px;
        }

        .resposta strong {
            display: block;
            color: #ff4545;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .resposta p {
            color: #bbb;
            font-size: 14px;
            line-height: 1.7;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .sucesso {
            background: rgba(69, 200, 121, .1);
            border: 1px solid #286b42;
            color: #45c879;
            padding: 17px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .vazio {
            background: #1d1d1d;
            border: 1px dashed #444;
            border-radius: 12px;
            padding: 40px 25px;
            text-align: center;
        }

        .vazio h2 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .vazio p {
            color: #aaa;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        @media (max-width: 700px) {
            body {
                padding: 25px 5%;
            }

            h1 {
                font-size: 28px;
            }

            .estatisticas {
                grid-template-columns: repeat(2, 1fr);
            }

            .card {
                padding: 18px;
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

        <header class="cabecalho">

            <div>
                <h1>Minhas Contribuições</h1>

                <p class="descricao">
                    Ajude a construir a Mortal Kombat Wiki e acompanhe suas sugestões.
                </p>
            </div>

            <a href="{{ route('contribuicoes.create') }}" class="botao">
                + Nova contribuição
            </a>

        </header>

        @if(session('success'))
            <div class="sucesso">
                {{ session('success') }}
            </div>
        @endif

        <section class="estatisticas">

            <div class="estatistica">
                <strong class="total">
                    {{ $contribuicoes->count() }}
                </strong>
                <span>Total de contribuições</span>
            </div>

            <div class="estatistica">
                <strong class="pendentes">
                    {{ $contribuicoes->where('status', 'pendente')->count() }}
                </strong>
                <span>Pendentes</span>
            </div>

            <div class="estatistica">
                <strong class="aprovadas">
                    {{ $contribuicoes->where('status', 'aprovada')->count() }}
                </strong>
                <span>Aprovadas</span>
            </div>

            <div class="estatistica">
                <strong class="recusadas">
                    {{ $contribuicoes->where('status', 'recusada')->count() }}
                </strong>
                <span>Recusadas</span>
            </div>

        </section>

        @if($contribuicoes->isEmpty())

            <section class="vazio">

                <h2>Nenhuma contribuição enviada</h2>

                <p>
                    Encontrou alguma informação incorreta ou tem uma ideia
                    para melhorar a Wiki? Envie sua primeira contribuição!
                </p>

                <a href="{{ route('contribuicoes.create') }}" class="botao">
                    Enviar contribuição
                </a>

            </section>

        @else

            <section class="lista">

                @foreach($contribuicoes as $contribuicao)

                    <article class="card">

                        <div class="card-topo">

                            <span class="tipo">
                                {{ match($contribuicao->tipo) {
                                    'sugestao' => 'Sugestão',
                                    'correcao' => 'Correção',
                                    'novo_conteudo' => 'Novo conteúdo',
                                    default => 'Contribuição'
                                } }}
                            </span>

                            <span class="status status-{{ $contribuicao->status }}">
                                {{ ucfirst($contribuicao->status) }}
                            </span>

                        </div>

                        <h2>{{ $contribuicao->titulo }}</h2>

                        <p class="conteudo">{{ $contribuicao->descricao }}</p>

                        <span class="data">
                            Enviada em {{ $contribuicao->created_at->format('d/m/Y H:i') }}
                        </span>

                        @if($contribuicao->resposta_admin)

                            <div class="resposta">

                                <strong>Resposta da administração</strong>

                                <p>{{ $contribuicao->resposta_admin }}</p>

                                @if($contribuicao->revisado_em)
                                    <span class="data">
                                        Analisada em {{ $contribuicao->revisado_em->format('d/m/Y H:i') }}
                                    </span>
                                @endif

                            </div>

                        @endif

                    </article>

                @endforeach

            </section>

        @endif

    </main>

</body>
</html>
