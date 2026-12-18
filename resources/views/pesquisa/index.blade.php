<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesquisa | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0b0b0d;
            color: #f1eee9;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        header {
            min-height: 82px;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            background: #101012;
            border-bottom: 1px solid #342126;
        }

        .logo {
            color: #f1eee9;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .logo span {
            color: #b8323b;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        nav a {
            color: #c9c5c0;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
        }

        nav a:hover {
            color: #e14b55;
        }

        .container {
            width: 84%;
            max-width: 1200px;
            margin: 65px auto;
        }

        .eyebrow {
            color: #d64a52;
            font-size: 11px;
            letter-spacing: 4px;
            font-weight: bold;
        }

        h1 {
            font-size: clamp(30px, 5vw, 45px);
            margin: 15px 0;
        }

        .summary {
            color: #aaa29d;
            font-size: 14px;
            line-height: 1.8;
        }

        .search-page-form {
            display: flex;
            margin: 30px 0 50px;
            gap: 12px;
        }

        .search-page-form input {
            flex: 1;
            min-width: 0;
            padding: 17px;
            background: #181719;
            border: 1px solid #38292c;
            color: #f1eee9;
            font-size: 15px;
            outline: none;
        }

        .search-page-form input:focus {
            border-color: #b8323b;
        }

        .search-page-form button {
            padding: 15px 25px;
            background: #a52e39;
            border: 1px solid #c0444d;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .result-group {
            margin-bottom: 45px;
        }

        .result-group h2 {
            font-size: 23px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #38292c;
        }

        .result-group h2 span {
            color: #d64a52;
            font-size: 13px;
            margin-left: 10px;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .result-card {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px;
            background: #171517;
            border: 1px solid #38292c;
            text-decoration: none;
            color: #f1eee9;
            transition: .2s;
        }

        .result-card:hover {
            border-color: #b8323b;
            transform: translateY(-3px);
        }

        .result-card img,
        .result-placeholder {
            width: 65px;
            height: 85px;
            object-fit: contain;
            background: #211d20;
            flex-shrink: 0;
        }

        .result-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b8323b;
            font-weight: bold;
        }

        .result-card h3 {
            font-size: 17px;
            margin: 8px 0;
            overflow-wrap: anywhere;
        }

        .result-card p {
            color: #aaa29d;
            font-size: 12px;
            line-height: 1.6;
        }

        .result-type {
            color: #d64a52;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .empty {
            padding: 45px;
            border: 1px solid #38292c;
            background: #171517;
            text-align: center;
            color: #aaa29d;
            line-height: 1.8;
        }

        footer {
            padding: 32px;
            text-align: center;
            border-top: 1px solid #30272a;
            color: #777;
            font-size: 11px;
            letter-spacing: 2px;
        }

        @media (max-width: 1000px) {
            .result-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            header {
                flex-direction: column;
            }

            .container {
                width: 90%;
            }

            .result-grid {
                grid-template-columns: 1fr;
            }

            .search-page-form button {
                padding: 12px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

<x-wiki-header />

<main class="container">

    <span class="eyebrow">ENCICLOPÉDIA MORTAL KOMBAT</span>

    <h1>Resultados da pesquisa</h1>

    <p class="summary">
        @if (mb_strlen($busca) >= 2)
            {{ $total }} resultado(s) exibido(s) para "{{ $busca }}".
        @else
            Digite pelo menos dois caracteres para pesquisar.
        @endif
    </p>

    <form class="search-page-form"
          action="{{ route('pesquisa.index') }}"
          method="GET">

        <input
            type="search"
            name="q"
            value="{{ $busca }}"
            placeholder="Personagens, jogos ou reinos..."
            aria-label="Pesquisar"
            maxlength="100"
            minlength="2"
            required
        >

        <button type="submit">PESQUISAR</button>

    </form>

    @foreach ([
        'personagens' => 'Personagens',
        'jogos' => 'Jogos',
        'reinos' => 'Reinos'
    ] as $tipo => $titulo)

        @if ($resultados[$tipo]->isNotEmpty())

            <section class="result-group">

                <h2>
                    {{ $titulo }}
                    <span>{{ $resultados[$tipo]->count() }}</span>
                </h2>

                <div class="result-grid">

                    @foreach ($resultados[$tipo] as $item)

                        <a href="{{ $item['url'] }}"
                           class="result-card">

                            @if ($item['imagem'])

                                <img
                                    src="{{ $item['imagem'] }}"
                                    alt=""
                                    loading="lazy"
                                >

                            @else

                                <div class="result-placeholder">
                                    MK
                                </div>

                            @endif

                            <div>

                                <span class="result-type">
                                    {{ $item['tipo'] }}
                                </span>

                                <h3>{{ $item['nome'] }}</h3>

                                <p>{{ $item['descricao'] }}</p>

                            </div>

                        </a>

                    @endforeach

                </div>

            </section>

        @endif

    @endforeach

    @if ($total === 0 && mb_strlen($busca) >= 2)

        <div class="empty">
            <h2>Nenhum resultado encontrado</h2>
            <p>Tente pesquisar outro nome ou termo.</p>
        </div>

    @endif

</main>

<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>