
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Contribuições | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0b0b0d;
            color: #f1eee9;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            padding: 35px 5%;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .voltar {
            display: inline-block;
            color: #ff4545;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 30px;
        }

        .voltar:hover {
            color: #ff7777;
        }

        .header-label {
            display: block;
            margin-bottom: 12px;
            color: #e32636;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        h1 {
            font-size: 32px;
            margin: 12px 0;
        }

        .subtitulo {
            color: #999;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        /* ESTATÍSTICAS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            padding: 24px;
            text-decoration: none;
            color: #eee;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: #743039;
            transform: translateY(-3px);
        }

        .stat-card.active {
            border-color: #b51220;
            background: #201416;
        }

        .stat-card span {
            color: #999;
            font-size: 13px;
        }

        .stat-card strong {
            display: block;
            font-size: 32px;
            margin-top: 12px;
        }

        .yellow {
            color: #e9b949;
        }

        .green {
            color: #45c879;
        }

        .red {
            color: #ff4545;
        }

        /* MENSAGENS */

        .success {
            padding: 18px;
            margin-bottom: 25px;
            background: rgba(69,200,121,.08);
            border: 1px solid #28553b;
            border-left: 4px solid #45c879;
            border-radius: 7px;
            color: #45c879;
            font-size: 14px;
        }

        /* LISTAGEM */

        .panel {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
            border-bottom: 1px solid #292929;
        }

        .panel-header h2 {
            font-size: 18px;
        }

        .panel-header p {
            color: #888;
            font-size: 13px;
            margin-top: 8px;
        }

        .filtros {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filtro {
            padding: 9px 13px;
            border: 1px solid #333;
            border-radius: 6px;
            color: #aaa;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .filtro:hover {
            color: #fff;
            border-color: #777;
        }

        .filtro.active {
            background: rgba(181,18,32,.15);
            border-color: #b51220;
            color: #ff4545;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #191919;
            color: #888;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        th,
        td {
            padding: 20px;
            border-bottom: 1px solid #292929;
        }

        td {
            color: #ccc;
            vertical-align: middle;
            overflow-wrap: anywhere;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #1b1b1b;
        }

        .titulo {
            display: block;
            color: #eee;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .resumo {
            color: #888;
            font-size: 12px;
            line-height: 1.6;
            max-width: 350px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-pendente {
            background: rgba(233,185,73,.12);
            color: #e9b949;
        }

        .status-aprovada {
            background: rgba(69,200,121,.12);
            color: #45c879;
        }

        .status-recusada {
            background: rgba(255,69,69,.12);
            color: #ff4545;
        }

        .acao {
            display: inline-block;
            background: #b51220;
            color: #fff;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .acao:hover {
            background: #d71920;
        }

        .acao.visualizar {
            background: #292929;
            border: 1px solid #444;
            color: #ddd;
        }

        .acao.visualizar:hover {
            background: #383838;
        }

        /* ESTADO VAZIO */

        .empty {
            padding: 60px 20px;
            text-align: center;
        }

        .empty h3 {
            color: #ddd;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .empty p {
            color: #888;
            font-size: 14px;
        }

        /* PAGINAÇÃO */

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px;
            border-top: 1px solid #292929;
        }

        .pagination p {
            color: #888;
            font-size: 12px;
        }

        .pagination-buttons {
            display: flex;
            gap: 10px;
        }

        .page-button {
            display: inline-block;
            padding: 10px 15px;
            border: 1px solid #444;
            border-radius: 6px;
            color: #ddd;
            font-size: 12px;
            text-decoration: none;
        }

        .page-button:hover {
            border-color: #b51220;
            color: #ff4545;
        }

        .page-button.disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        footer {
            color: #666;
            font-size: 12px;
            text-align: center;
            padding: 35px 0 10px;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 500px) {
            body {
                padding: 25px 4%;
            }

            h1 {
                font-size: 26px;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-card strong {
                font-size: 27px;
            }

            .panel-header {
                padding: 18px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <main class="container">

        <a href="{{ route('admin.index') }}" class="voltar">
            ← Voltar ao painel administrativo
        </a>

        <span class="header-label">
            GERENCIAMENTO DA COMUNIDADE
        </span>

        <h1>Gerenciar contribuições</h1>

        <p class="subtitulo">
            Analise as sugestões, correções e novos conteúdos
            enviados pelos membros da Mortal Kombat Wiki.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ESTATÍSTICAS -->

        <section class="stats">

            <a
                href="{{ route('admin.contribuicoes.index') }}"
                class="stat-card {{ $status === 'todas' ? 'active' : '' }}">

                <span>Total de contribuições</span>
                <strong>{{ $total }}</strong>

            </a>

            <a
                href="{{ route('admin.contribuicoes.index', ['status' => 'pendente']) }}"
                class="stat-card {{ $status === 'pendente' ? 'active' : '' }}">

                <span>Pendentes</span>
                <strong class="yellow">{{ $pendentes }}</strong>

            </a>

            <a
                href="{{ route('admin.contribuicoes.index', ['status' => 'aprovada']) }}"
                class="stat-card {{ $status === 'aprovada' ? 'active' : '' }}">

                <span>Aprovadas</span>
                <strong class="green">{{ $aprovadas }}</strong>

            </a>

            <a
                href="{{ route('admin.contribuicoes.index', ['status' => 'recusada']) }}"
                class="stat-card {{ $status === 'recusada' ? 'active' : '' }}">

                <span>Recusadas</span>
                <strong class="red">{{ $recusadas }}</strong>

            </a>

        </section>

        <!-- LISTAGEM -->

        <section class="panel">

            <header class="panel-header">

                <div>

                    <h2>Contribuições da comunidade</h2>

                    <p>
                        Selecione uma contribuição para visualizar seus detalhes.
                    </p>

                </div>

                <nav class="filtros">

                    @foreach ([
                        'todas' => 'Todas',
                        'pendente' => 'Pendentes',
                        'aprovada' => 'Aprovadas',
                        'recusada' => 'Recusadas'
                    ] as $valor => $nome)

                        <a
                            href="{{ route('admin.contribuicoes.index', ['status' => $valor]) }}"
                            class="filtro {{ $status === $valor ? 'active' : '' }}">

                            {{ $nome }}

                        </a>

                    @endforeach

                </nav>

            </header>

            @if ($contribuicoes->isEmpty())

                <div class="empty">

                    <h3>Nenhuma contribuição encontrada</h3>

                    <p>
                        Não existem contribuições com o filtro selecionado.
                    </p>

                </div>

            @else

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Contribuição</th>
                                <th>Autor</th>
                                <th>Tipo</th>
                                <th>Data</th>
                                <th>Status</th>
                                <th>Ação</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($contribuicoes as $contribuicao)

                                <tr>

                                    <td>
                                        #{{ $contribuicao->id }}
                                    </td>

                                    <td>

                                        <span class="titulo">
                                            {{ $contribuicao->titulo }}
                                        </span>

                                        <p class="resumo">
                                            {{ \Illuminate\Support\Str::limit($contribuicao->descricao, 100) }}
                                        </p>

                                    </td>

                                    <td>
                                        {{ $contribuicao->user?->name ?? 'Usuário removido' }}
                                    </td>

                                    <td>

                                        {{ match ($contribuicao->tipo) {
                                            'sugestao' => 'Sugestão',
                                            'correcao' => 'Correção',
                                            'novo_conteudo' => 'Novo conteúdo',
                                            default => 'Outro'
                                        } }}

                                    </td>

                                    <td>
                                        {{ $contribuicao->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <span class="status status-{{ $contribuicao->status }}">
                                            {{ ucfirst($contribuicao->status) }}
                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.contribuicoes.show', $contribuicao->id) }}"
                                            class="acao {{ $contribuicao->status !== 'pendente' ? 'visualizar' : '' }}">

                                            {{ $contribuicao->status === 'pendente' ? 'Analisar' : 'Visualizar' }}

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- PAGINAÇÃO -->

                <div class="pagination">

                    <p>
                        Mostrando {{ $contribuicoes->firstItem() }}
                        até {{ $contribuicoes->lastItem() }}
                        de {{ $contribuicoes->total() }} contribuições.
                    </p>

                    <div class="pagination-buttons">

                        @if ($contribuicoes->onFirstPage())

                            <span class="page-button disabled">
                                ← Anterior
                            </span>

                        @else

                            <a
                                href="{{ $contribuicoes->previousPageUrl() }}"
                                class="page-button">

                                ← Anterior

                            </a>

                        @endif

                        @if ($contribuicoes->hasMorePages())

                            <a
                                href="{{ $contribuicoes->nextPageUrl() }}"
                                class="page-button">

                                Próxima →

                            </a>

                        @else

                            <span class="page-button disabled">
                                Próxima →
                            </span>

                        @endif

                    </div>

                </div>

            @endif

        </section>

        <footer>
            Mortal Kombat Wiki &copy; {{ date('Y') }} — Área administrativa
        </footer>

    </main>

</body>
</html>
