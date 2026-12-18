
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar usuários | Mortal Kombat Wiki</title>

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
            margin: 0 auto;
        }

        /* CABEÇALHO */

        .voltar {
            display: inline-block;
            color: #ff4545;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 30px;
            transition: .2s;
        }

        .voltar:hover {
            color: #ff8585;
        }

        .header-label {
            display: block;
            color: #e32636;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #999;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* MENSAGENS */

        .alert {
            padding: 16px 20px;
            border-radius: 7px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .alert-success {
            color: #45c879;
            background: rgba(69,200,121,.08);
            border: 1px solid rgba(69,200,121,.25);
        }

        .alert-error {
            color: #ff4545;
            background: rgba(255,69,69,.08);
            border: 1px solid rgba(255,69,69,.25);
        }

        /* ESTATÍSTICAS */

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            display: block;
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            padding: 24px;
            color: inherit;
            text-decoration: none;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: #b51220;
            transform: translateY(-3px);
        }

        .stat-card.active {
            border-color: #b51220;
            background: #1c1214;
        }

        .stat-card span {
            color: #999;
            font-size: 13px;
        }

        .stat-card strong {
            display: block;
            font-size: 34px;
            margin: 12px 0 6px;
        }

        .stat-card small {
            color: #777;
            font-size: 12px;
        }

        .red {
            color: #ff4545;
        }

        /* PESQUISA E FILTROS */

        .filters {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 20px;
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        .search {
            flex: 1;
            min-width: 200px;
        }

        input,
        select {
            width: 100%;
            background: #101012;
            border: 1px solid #333;
            color: #eee;
            border-radius: 6px;
            padding: 13px 15px;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus {
            border-color: #b51220;
        }

        input::placeholder {
            color: #777;
        }

        select {
            width: 190px;
            cursor: pointer;
            color-scheme: dark;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 6px;
            padding: 13px 20px;
            background: #b51220;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #d21b2b;
        }

        .btn-secondary {
            background: #252525;
            border: 1px solid #383838;
            color: #ccc;
        }

        .btn-secondary:hover {
            background: #333;
        }

        /* LISTAGEM */

        .panel {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            overflow: hidden;
        }

        .panel-header {
            padding: 22px;
            border-bottom: 1px solid #292929;
        }

        .panel-header h2 {
            font-size: 18px;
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
            white-space: nowrap;
        }

        th,
        td {
            padding: 18px;
            border-bottom: 1px solid #292929;
        }

        td {
            color: #ccc;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #1b1b1b;
        }

        /* INFORMAÇÕES DO USUÁRIO */

        .user-info {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 220px;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #743039;
            object-fit: cover;
            flex-shrink: 0;
        }

        .avatar-placeholder {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #743039;
            background: #2b171a;
            color: #ff4545;
            font-size: 15px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .user-details {
            min-width: 0;
        }

        .user-details strong {
            display: block;
            color: #f1eee9;
            font-size: 14px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .user-details small {
            color: #888;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .you {
            display: inline-block;
            color: #999;
            font-size: 10px;
            font-weight: normal;
            margin-left: 5px;
        }

        /* PERMISSÕES */

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-admin {
            color: #ff4545;
            background: rgba(181,18,32,.15);
            border: 1px solid rgba(181,18,32,.25);
        }

        .status-user {
            color: #bbb;
            background: #292929;
            border: 1px solid #383838;
        }

        .date {
            white-space: nowrap;
        }

        .activity {
            line-height: 1.8;
            white-space: nowrap;
            color: #aaa;
            font-size: 12px;
        }

        .action {
            padding: 9px 15px;
            font-size: 12px;
        }

        /* ESTADO VAZIO */

        .empty {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            color: #b51220;
            font-size: 40px;
            margin-bottom: 18px;
        }

        .empty h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .empty p {
            color: #888;
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* PAGINAÇÃO */

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px;
            border-top: 1px solid #292929;
        }

        .pagination-info {
            color: #888;
            font-size: 13px;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-link {
            display: inline-block;
            padding: 9px 14px;
            border: 1px solid #333;
            background: #202020;
            color: #ddd;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        a.page-link:hover {
            border-color: #b51220;
            color: #ff4545;
        }

        .page-link.disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .page-current {
            color: #ff4545;
            font-size: 13px;
            padding: 0 5px;
        }

        footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            padding: 30px 0 10px;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 750px) {
            body {
                padding: 25px 15px;
            }

            h1 {
                font-size: 27px;
            }

            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stat-card {
                padding: 18px;
            }

            .stat-card strong {
                font-size: 28px;
            }

            .search {
                flex-basis: 100%;
            }

            select {
                flex: 1;
                min-width: 140px;
            }

            th,
            td {
                padding: 15px;
            }
        }

        @media (max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .filters {
                align-items: stretch;
                flex-direction: column;
            }

            select {
                width: 100%;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <main class="container">

        <!-- CABEÇALHO -->

        <a href="{{ route('admin.index') }}" class="voltar">
            ← Voltar ao painel administrativo
        </a>

        <header>

            <span class="header-label">
                GERENCIAMENTO DA COMUNIDADE
            </span>

            <h1>Gerenciar usuários</h1>

            <p class="subtitle">
                Visualize os membros cadastrados, acompanhe suas atividades
                e gerencie as permissões da Mortal Kombat Wiki.
            </p>

        </header>

        <!-- MENSAGENS -->

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if (session('error'))

            <div class="alert alert-error">
                {{ session('error') }}
            </div>

        @endif

        <!-- ESTATÍSTICAS -->

        <section class="stats">

            <a
                href="{{ route('admin.usuarios.index', ['role' => 'todos', 'busca' => $busca]) }}"
                class="stat-card {{ $role === 'todos' ? 'active' : '' }}"
            >

                <span>Total de usuários</span>

                <strong>{{ $total }}</strong>

                <small>Todos os usuários cadastrados</small>

            </a>

            <a
                href="{{ route('admin.usuarios.index', ['role' => 'admin', 'busca' => $busca]) }}"
                class="stat-card {{ $role === 'admin' ? 'active' : '' }}"
            >

                <span>Administradores</span>

                <strong class="red">{{ $administradores }}</strong>

                <small>Contas com acesso administrativo</small>

            </a>

            <a
                href="{{ route('admin.usuarios.index', ['role' => 'user', 'busca' => $busca]) }}"
                class="stat-card {{ $role === 'user' ? 'active' : '' }}"
            >

                <span>Membros</span>

                <strong>{{ $membros }}</strong>

                <small>Usuários comuns da comunidade</small>

            </a>

        </section>

        <!-- PESQUISA E FILTROS -->

        <form
            action="{{ route('admin.usuarios.index') }}"
            method="GET"
            class="filters"
        >

            <div class="search">

                <input
                    type="search"
                    name="busca"
                    value="{{ $busca }}"
                    placeholder="Pesquisar por nome ou e-mail..."
                    aria-label="Pesquisar usuários"
                >

            </div>

            <select name="role" aria-label="Tipo de conta">

                <option
                    value="todos"
                    @selected($role === 'todos')
                >
                    Todos os usuários
                </option>

                <option
                    value="admin"
                    @selected($role === 'admin')
                >
                    Administradores
                </option>

                <option
                    value="user"
                    @selected($role === 'user')
                >
                    Membros
                </option>

            </select>

            <button type="submit" class="btn">
                Pesquisar
            </button>

            <a
                href="{{ route('admin.usuarios.index') }}"
                class="btn btn-secondary"
            >
                Limpar
            </a>

        </form>

        <!-- LISTAGEM DE USUÁRIOS -->

        <section class="panel">

            <div class="panel-header">

                <h2>Usuários cadastrados</h2>

                <p>
                    {{ $usuarios->total() }}
                    {{ $usuarios->total() === 1 ? 'usuário encontrado' : 'usuários encontrados' }}.
                </p>

            </div>

            @if ($usuarios->isEmpty())

                <div class="empty">

                    <div class="empty-icon">♟</div>

                    <h3>Nenhum usuário encontrado</h3>

                    <p>
                        Tente pesquisar outro nome, e-mail
                        ou alterar os filtros selecionados.
                    </p>

                    <a
                        href="{{ route('admin.usuarios.index') }}"
                        class="btn btn-secondary"
                    >
                        Limpar filtros
                    </a>

                </div>

            @else

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Usuário</th>
                                <th>Permissão</th>
                                <th>Atividade</th>
                                <th>Cadastro</th>
                                <th>Ações</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($usuarios as $usuario)

                                <tr>

                                    <td>
                                        #{{ $usuario->id }}
                                    </td>

                                    <td>

                                        <div class="user-info">

                                            @if ($usuario->avatar)

                                                <img
                                                    src="{{ asset('storage/' . $usuario->avatar) }}"
                                                    alt="Foto de perfil"
                                                    class="avatar"
                                                >

                                            @else

                                                <div class="avatar-placeholder">
                                                    {{ $usuario->initials() }}
                                                </div>

                                            @endif

                                            <div class="user-details">

                                                <strong>

                                                    {{ $usuario->name }}

                                                    @if ($usuario->id === auth()->id())

                                                        <span class="you">
                                                            (Você)
                                                        </span>

                                                    @endif

                                                </strong>

                                                <small>
                                                    {{ $usuario->email }}
                                                </small>

                                            </div>

                                        </div>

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

                                    <td>

                                        <div class="activity">

                                            <div>
                                                {{ $usuario->favorites_count }}
                                                {{ $usuario->favorites_count === 1 ? 'favorito' : 'favoritos' }}
                                            </div>

                                            <div>
                                                {{ $usuario->comentarios_count }}
                                                {{ $usuario->comentarios_count === 1 ? 'comentário' : 'comentários' }}
                                            </div>

                                        </div>

                                    </td>

                                    <td class="date">

                                        {{ $usuario->created_at->format('d/m/Y') }}

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.usuarios.show', $usuario->id) }}"
                                            class="btn action"
                                        >
                                            Visualizar
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- PAGINAÇÃO -->

                @if ($usuarios->hasPages())

                    <div class="pagination">

                        <div class="pagination-info">

                            Exibindo {{ $usuarios->firstItem() }}
                            a {{ $usuarios->lastItem() }}
                            de {{ $usuarios->total() }} usuários.

                        </div>

                        <div class="pagination-links">

                            @if ($usuarios->onFirstPage())

                                <span class="page-link disabled">
                                    ← Anterior
                                </span>

                            @else

                                <a
                                    href="{{ $usuarios->previousPageUrl() }}"
                                    class="page-link"
                                >
                                    ← Anterior
                                </a>

                            @endif

                            <span class="page-current">

                                {{ $usuarios->currentPage() }}
                                /
                                {{ $usuarios->lastPage() }}

                            </span>

                            @if ($usuarios->hasMorePages())

                                <a
                                    href="{{ $usuarios->nextPageUrl() }}"
                                    class="page-link"
                                >
                                    Próxima →
                                </a>

                            @else

                                <span class="page-link disabled">
                                    Próxima →
                                </span>

                            @endif

                        </div>

                    </div>

                @endif

            @endif

        </section>

        <footer>
            Mortal Kombat Wiki &copy; {{ date('Y') }} — Área administrativa
        </footer>

    </main>

</body>
</html>
