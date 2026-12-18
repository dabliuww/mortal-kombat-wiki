
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração | Mortal Kombat Wiki</title>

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
        }

        /* BARRA LATERAL */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 250px;
            background: #111113;
            border-right: 1px solid #292929;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .logo {
            font-size: 21px;
            font-weight: 900;
            letter-spacing: 2px;
            line-height: 1.4;
        }

        .logo span {
            color: #e32636;
        }

        .admin-label {
            color: #888;
            font-size: 10px;
            letter-spacing: 4px;
            margin-top: 7px;
            margin-bottom: 40px;
        }

        .nav-title {
            color: #777;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 20px 12px 12px;
        }

        .nav-item {
            display: block;
            padding: 14px 12px;
            color: #aaa;
            font-size: 14px;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .nav-item.active {
            color: #ff4545;
            background: rgba(181,18,32,.15);
            border-left: 3px solid #e32636;
            font-weight: bold;
        }

        a.nav-item:hover {
            background: #222;
            color: #fff;
        }

        .nav-item.disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
            border-top: 1px solid #292929;
        }

        /* CONTEÚDO PRINCIPAL */

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header-label {
            color: #e32636;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .header h1 {
            font-size: 32px;
            margin: 10px 0;
        }

        .header p {
            color: #999;
            font-size: 14px;
        }

        .admin-user {
            padding: 14px 20px;
            border: 1px solid #333;
            border-radius: 8px;
            background: #151515;
        }

        .admin-user strong {
            display: block;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .admin-user span {
            display: block;
            color: #ff4545;
            font-size: 11px;
            margin-top: 6px;
        }

        .welcome {
            padding: 28px;
            background:
                radial-gradient(
                    ellipse at right,
                    rgba(181,18,32,.20),
                    transparent 65%
                ),
                #151515;
            border: 1px solid #342126;
            border-left: 4px solid #b51220;
            border-radius: 9px;
            margin-bottom: 35px;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #aaa;
            font-size: 14px;
            line-height: 1.7;
        }

        /* ESTATÍSTICAS */

        .section-title {
            font-size: 17px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 45px;
            height: 3px;
            background: #b51220;
            margin-top: 10px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            padding: 24px;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: #743039;
            transform: translateY(-3px);
        }

        .stat-card span {
            color: #999;
            font-size: 13px;
        }

        .stat-card strong {
            display: block;
            font-size: 34px;
            margin: 12px 0 5px;
        }

        .stat-card small {
            color: #777;
            font-size: 11px;
        }

        .red {
            color: #ff4545;
        }

        .yellow {
            color: #e9b949;
        }

        .green {
            color: #45c879;
        }

        /* TABELAS */

        .panel {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .panel-header {
            padding: 22px;
            border-bottom: 1px solid #292929;
        }

        .panel-header h2 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .panel-header p {
            color: #888;
            font-size: 13px;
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
            padding: 18px 22px;
            border-bottom: 1px solid #292929;
        }

        td {
            color: #ccc;
            overflow-wrap: anywhere;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #1b1b1b;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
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

        .status-admin {
            background: rgba(181,18,32,.15);
            color: #ff4545;
        }

        .status-user {
            background: #292929;
            color: #bbb;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #888;
        }

        footer {
            color: #666;
            font-size: 12px;
            text-align: center;
            padding: 20px 0;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 25px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #292929;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 26px;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-card strong {
                font-size: 27px;
            }
        }

        @media (max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <!-- BARRA LATERAL -->

    <aside class="sidebar">

        <div class="logo">
            MORTAL <span>KOMBAT</span>
        </div>

        <div class="admin-label">
            ADMINISTRAÇÃO
        </div>

        <nav>

            <div class="nav-title">GERENCIAMENTO</div>

            <a href="{{ route('admin.index') }}" class="nav-item active">
                Visão geral
            </a>

            <a href="{{ route('admin.contribuicoes.index') }}" class="nav-item">
                Contribuições
            </a>

            <a href="{{ route('admin.usuarios.index') }}" class="nav-item">
                Usuários
            </a>

            <a href="{{ route('admin.comentarios.index') }}" class="nav-item">
                Comentários
            </a>

            <div class="nav-title">CONTEÚDO DA WIKI</div>

            <a href="{{ route('admin.conteudo.index', 'personagens') }}" class="nav-item">Personagens</a>

            <a href="{{ route('admin.conteudo.index', 'jogos') }}" class="nav-item">Jogos</a>

            <a href="{{ route('admin.conteudo.index', 'reinos') }}" class="nav-item">Reinos</a>

        </nav>

        <div class="sidebar-bottom">

            <a href="{{ route('dashboard') }}" class="nav-item">
                Minha conta
            </a>

            <a href="{{ route('home') }}" class="nav-item">
                ← Voltar à Wiki
            </a>

        </div>

    </aside>

    <!-- CONTEÚDO PRINCIPAL -->

    <main class="main">

        <header class="header">

            <div>

                <span class="header-label">
                    CENTRAL DE CONTROLE
                </span>

                <h1>Painel administrativo</h1>

                <p>
                    Gerencie o conteúdo e a comunidade da Wiki.
                </p>

            </div>

            <div class="admin-user">

                <strong>{{ auth()->user()->name }}</strong>

                <span>Administrador</span>

            </div>

        </header>

        <section class="welcome">

            <h2>
                Bem-vindo, {{ auth()->user()->name }}!
            </h2>

            <p>
                Esta é a central administrativa da Mortal Kombat Wiki.
                Acompanhe as atividades da comunidade, analise contribuições
                e gerencie as informações do universo Mortal Kombat.
            </p>

        </section>

        <!-- ESTATÍSTICAS GERAIS -->

        <h2 class="section-title">Visão geral</h2>

        <section class="stats">

            <article class="stat-card">
                <span>Usuários cadastrados</span>
                <strong>{{ $totalUsuarios }}</strong>
                <small>Total de membros da comunidade</small>
            </article>

            <article class="stat-card">
                <span>Administradores</span>
                <strong class="red">{{ $totalAdministradores }}</strong>
                <small>Contas com acesso administrativo</small>
            </article>

            <article class="stat-card">
                <span>Personagens</span>
                <strong>{{ $totalPersonagens }}</strong>
                <small>Personagens cadastrados na Wiki</small>
            </article>

            <article class="stat-card">
                <span>Jogos</span>
                <strong>{{ $totalJogos }}</strong>
                <small>Jogos registrados no catálogo</small>
            </article>

            <article class="stat-card">
                <span>Reinos</span>
                <strong>{{ $totalReinos }}</strong>
                <small>Reinos cadastrados</small>
            </article>

            <article class="stat-card">
                <span>Comentários</span>
                <strong>{{ $totalComentarios }}</strong>
                <small>Comentários da comunidade</small>
            </article>

        </section>

        <!-- CONTRIBUIÇÕES -->

        <h2 class="section-title">Contribuições da comunidade</h2>

        <section class="stats">

            <article class="stat-card">
                <span>Total de contribuições</span>
                <strong>{{ $totalContribuicoes }}</strong>
                <small>Todas as contribuições enviadas</small>
            </article>

            <article class="stat-card">
                <span>Pendentes</span>
                <strong class="yellow">{{ $contribuicoesPendentes }}</strong>
                <small>Aguardando análise</small>
            </article>

            <article class="stat-card">
                <span>Aprovadas</span>
                <strong class="green">{{ $contribuicoesAprovadas }}</strong>
                <small>Contribuições aceitas</small>
            </article>

            <article class="stat-card">
                <span>Recusadas</span>
                <strong class="red">{{ $contribuicoesRecusadas }}</strong>
                <small>Contribuições não aceitas</small>
            </article>

        </section>

        <!-- CONTRIBUIÇÕES RECENTES -->

        <section class="panel">

            <div class="panel-header">

                <h2>Contribuições recentes</h2>

                <p>
                    Últimas cinco contribuições enviadas pela comunidade.
                </p>

            </div>

            @if ($contribuicoesRecentes->isEmpty())

                <div class="empty">
                    Nenhuma contribuição registrada.
                </div>

            @else

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Autor</th>
                                <th>Tipo</th>
                                <th>Data</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($contribuicoesRecentes as $contribuicao)

                                <tr>

                                    <td>
                                        {{ $contribuicao->titulo }}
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

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

        <!-- USUÁRIOS RECENTES -->

        <section class="panel">

            <div class="panel-header">

                <h2>Usuários recentes</h2>

                <p>
                    Últimos cinco membros cadastrados na comunidade.
                </p>

            </div>

            @if ($usuariosRecentes->isEmpty())

                <div class="empty">
                    Nenhum usuário cadastrado.
                </div>

            @else

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Cadastro</th>
                                <th>Tipo de conta</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($usuariosRecentes as $usuario)

                                <tr>

                                    <td>{{ $usuario->name }}</td>

                                    <td>{{ $usuario->email }}</td>

                                    <td>
                                        {{ $usuario->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        @if ($usuario->isAdmin())

                                            <span class="status status-admin">
                                                Administrador
                                            </span>

                                        @else

                                            <span class="status status-user">
                                                Membro
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

        <footer>
            Mortal Kombat Wiki &copy; {{ date('Y') }} — Área administrativa
        </footer>

    </main>

</body>
</html>
