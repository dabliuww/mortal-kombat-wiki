@extends('admin.layouts.gerenciamento')

@section('titulo', 'Detalhes do usuário')

@section('cabecalho')

    <a href="{{ route('admin.usuarios.index') }}" class="voltar">
        ← Voltar aos usuários
    </a>

    <span class="header-label">
        GERENCIAMENTO DA COMUNIDADE
    </span>

    <h1>Detalhes do usuário</h1>

    <p class="subtitle">
        Visualize as informações, atividades e permissões desta conta.
    </p>

@endsection

@section('conteudo')

    <section class="panel profile">

        @if ($usuario->avatar)

            <img
                src="{{ asset('storage/' . $usuario->avatar) }}"
                class="avatar"
                alt="Foto de perfil"
            >

        @else

            <div class="avatar avatar-placeholder">
                {{ $usuario->initials() }}
            </div>

        @endif

        <div>

            <h2>{{ $usuario->name }}</h2>

            <p class="muted">{{ $usuario->email }}</p>

            <p class="muted">
                ID: #{{ $usuario->id }}
                • Cadastro: {{ $usuario->created_at->format('d/m/Y') }}
            </p>

            <span class="status {{ $usuario->isAdmin() ? 'status-admin' : '' }}">
                {{ $usuario->isAdmin() ? 'Administrador' : 'Membro' }}
            </span>

            @if ($usuario->id === auth()->id())
                <span class="status">Sua conta</span>
            @endif

        </div>

    </section>

    <section class="grid">

        <article class="stat">
            <span>Favoritos</span>
            <strong>{{ $usuario->favorites_count }}</strong>
        </article>

        <article class="stat">
            <span>Comentários</span>
            <strong>{{ $usuario->comentarios_count }}</strong>
        </article>

        <article class="stat">
            <span>Contribuições</span>
            <strong>{{ $totalContribuicoes }}</strong>
        </article>

    </section>

    <section class="panel">

        <h2>Permissões da conta</h2>

        @if ($usuario->id === auth()->id())

            <p class="muted">
                Por segurança, você não pode alterar suas próprias permissões.
            </p>

        @else

            <p class="subtitle">
                Defina se este usuário será um membro comum ou administrador.
                Administradores possuem acesso ao painel administrativo.
            </p>

            <form
                method="POST"
                action="{{ route('admin.usuarios.update', $usuario->id) }}"
                class="filters"
                onsubmit="return confirm('Deseja realmente alterar as permissões desta conta?')"
            >

                @csrf
                @method('PUT')

                <select name="role" required>

                    <option value="user" @selected($usuario->role === 'user')>
                        Membro
                    </option>

                    <option value="admin" @selected($usuario->role === 'admin')>
                        Administrador
                    </option>

                </select>

                <button class="btn" type="submit">
                    Salvar permissões
                </button>

            </form>

        @endif

    </section>

    <section class="panel danger">

        <h2>Zona de perigo</h2>

        @if ($usuario->id === auth()->id())

            <p class="muted">
                Você não pode excluir sua própria conta por este painel.
            </p>

        @else

            <p class="subtitle">
                A exclusão é permanente e poderá remover os comentários,
                favoritos e contribuições vinculados à conta.
            </p>

            <form
                method="POST"
                action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                onsubmit="return confirm('Excluir esta conta permanentemente? Esta ação não pode ser desfeita.')"
            >

                @csrf
                @method('DELETE')

                <button class="btn" type="submit">
                    Excluir usuário
                </button>

            </form>

        @endif

    </section>

@endsection