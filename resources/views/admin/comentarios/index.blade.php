@extends('admin.layouts.gerenciamento')

@section('titulo', 'Moderação de comentários')

@section('cabecalho')

    <a href="{{ route('admin.index') }}" class="voltar">
        ← Voltar ao painel administrativo
    </a>

    <span class="header-label">
        GERENCIAMENTO DA COMUNIDADE
    </span>

    <h1>Moderação de comentários</h1>

    <p class="subtitle">
        Acompanhe as interações da comunidade e remova comentários inadequados.
    </p>

@endsection

@section('conteudo')

    <section class="grid">

        <article class="stat">
            <span>Total de comentários</span>
            <strong>{{ $total }}</strong>
        </article>

        <article class="stat">
            <span>Comentários em personagens</span>
            <strong class="red">{{ $totalPersonagens }}</strong>
        </article>

        <article class="stat">
            <span>Outros comentários</span>
            <strong>{{ $totalOutros }}</strong>
        </article>

    </section>

    <section class="panel">

        <form
            action="{{ route('admin.comentarios.index') }}"
            method="GET"
            class="filters"
        >

            <input
                type="search"
                name="busca"
                value="{{ $busca }}"
                placeholder="Pesquisar comentário ou usuário..."
                maxlength="150"
                aria-label="Pesquisar comentários"
            >

            <select name="tipo" aria-label="Tipo de conteúdo">

                <option value="todos" @selected($tipo === 'todos')>
                    Todos os conteúdos
                </option>

                <option value="personagem" @selected($tipo === 'personagem')>
                    Personagens
                </option>

                <option value="jogo" @selected($tipo === 'jogo')>
                    Jogos
                </option>

                <option value="reino" @selected($tipo === 'reino')>
                    Reinos
                </option>

            </select>

            <button type="submit" class="btn">
                Pesquisar
            </button>

            <a href="{{ route('admin.comentarios.index') }}" class="btn secondary">
                Limpar
            </a>

        </form>

    </section>

    <section class="panel">

        <h2>Comentários da comunidade</h2>

        <p class="muted">
            {{ $comentarios->total() }} comentário(s) encontrado(s).
        </p>

        @forelse ($comentarios as $comentario)

            <article class="comment">

                <div class="comment-header">

                    <div>

                        <strong>
                            {{ $comentario->user?->name ?? 'Usuário removido' }}
                        </strong>

                        <p class="muted">
                            {{ $comentario->created_at->format('d/m/Y H:i') }}
                        </p>

                    </div>

                    <span class="status">
                        #{{ $comentario->id }}
                    </span>

                </div>

                <p class="muted">

                    Publicado em:

                    <strong>

                        {{
                            $comentario->comentavel?->nome
                            ?? $comentario->comentavel?->titulo
                            ?? 'Conteúdo indisponível'
                        }}

                    </strong>

                </p>

                <div class="comment-content">{{ $comentario->conteudo }}</div>

                <div class="comment-footer">

                    @if ($comentario->user)

                        <a
                            href="{{ route('admin.usuarios.show', $comentario->user_id) }}"
                            class="btn secondary"
                        >
                            Visualizar usuário
                        </a>

                    @endif

                    <form
                        action="{{ route('admin.comentarios.destroy', $comentario->id) }}"
                        method="POST"
                        onsubmit="return confirm('Deseja excluir permanentemente este comentário?')"
                    >

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn">
                            Excluir comentário
                        </button>

                    </form>

                </div>

            </article>

        @empty

            <div class="empty">
                <h2>Nenhum comentário encontrado</h2>
                <p>Tente alterar a pesquisa ou os filtros.</p>
            </div>

        @endforelse

        @if ($comentarios->hasPages())

            <div class="pagination">

                @if (!$comentarios->onFirstPage())

                    <a href="{{ $comentarios->previousPageUrl() }}" class="btn secondary">
                        ← Anterior
                    </a>

                @endif

                <span class="muted">
                    {{ $comentarios->currentPage() }}
                    /
                    {{ $comentarios->lastPage() }}
                </span>

                @if ($comentarios->hasMorePages())

                    <a href="{{ $comentarios->nextPageUrl() }}" class="btn secondary">
                        Próxima →
                    </a>

                @endif

            </div>

        @endif

    </section>

@endsection