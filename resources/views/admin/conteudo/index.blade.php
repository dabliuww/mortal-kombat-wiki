@extends('admin.layouts.gerenciamento')

@section('titulo', 'Gerenciar ' . $config['titulo'])

@section('cabecalho')

    <a href="{{ route('admin.index') }}" class="voltar">
        ← Voltar ao painel administrativo
    </a>

    <span class="header-label">CONTEÚDO DA WIKI</span>

    <h1>Gerenciar {{ strtolower($config['titulo']) }}</h1>

    <p class="subtitle">
        Cadastre, edite e organize os conteúdos da enciclopédia.
    </p>

@endsection

@section('conteudo')

    <style>
        .content-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .content-toolbar h2 {
            margin-bottom: 5px;
        }

        .content-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .content-card {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: .2s;
        }

        .content-card:hover {
            border-color: #843039;
        }

        .content-image {
            height: 210px;
            background: radial-gradient(
                ellipse at center,
                #302024,
                #101012
            );
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #292929;
        }

        .content-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 12px;
        }

        .content-info {
            padding: 23px;
            flex: 1;
        }

        .content-info h2 {
            margin: 12px 0;
            overflow-wrap: anywhere;
        }

        .content-description {
            font-size: 13px;
            color: #999;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .content-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 18px 23px;
            border-top: 1px solid #292929;
        }

        @media (max-width: 1000px) {
            .content-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .content-list {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="panel">

        <div class="content-toolbar">

            <div>
                <h2>{{ $total }} registros cadastrados</h2>

                <p class="muted">
                    {{ $itens->total() }} resultado(s) encontrado(s).
                </p>
            </div>

            <a
                href="{{ route('admin.conteudo.create', $tipo) }}"
                class="btn"
            >
                + Cadastrar {{ strtolower($config['singular']) }}
            </a>

        </div>

        <form
            method="GET"
            action="{{ route('admin.conteudo.index', $tipo) }}"
            class="filters"
        >

            <input
                type="search"
                name="busca"
                value="{{ $busca }}"
                placeholder="Pesquisar pelo nome..."
                maxlength="150"
                aria-label="Pesquisar conteúdo"
            >

            <button type="submit" class="btn">
                Pesquisar
            </button>

            <a
                href="{{ route('admin.conteudo.index', $tipo) }}"
                class="btn secondary"
            >
                Limpar
            </a>

        </form>

    </section>

    @if ($tipo === 'personagens')

        <section class="panel">

            <p class="muted">
                Os personagens originais possuem páginas personalizadas.
                Seus nomes e exclusões estão temporariamente protegidos.
                Novos personagens aparecerão no catálogo, mas seus perfis
                completos serão integrados na próxima etapa.
            </p>

        </section>

    @endif

    <section class="content-list">

        @forelse ($itens as $item)

            @php
                $protegido = $tipo === 'personagens'
                    && in_array($item->nome, $originais, true);
            @endphp

            <article class="content-card">

                @if ($tipo !== 'reinos')

                    <div class="content-image">

                        @if ($item->imagem)

                            <img
                                src="{{ $item->imagem }}"
                                alt="{{ $item->nome }}"
                                loading="lazy"
                                onerror="this.hidden=true"
                            >

                        @else

                            <span class="muted">Sem imagem</span>

                        @endif

                    </div>

                @endif

                <div class="content-info">

                    <span class="status">
                        #{{ $item->id }}
                    </span>

                    @if ($tipo === 'jogos')
                        <span class="status">{{ $item->ano }}</span>
                    @elseif ($tipo === 'personagens')
                        <span class="status">
                            {{ $item->reino ?? 'Sem reino' }}
                        </span>
                    @else
                        <span class="status">
                            Ordem: {{ $item->numero }}
                        </span>
                    @endif

                    <h2>{{ $item->nome }}</h2>

                    <p class="content-description">
                        {{ \Illuminate\Support\Str::limit(
                            $item->descricao
                            ?? $item->historia
                            ?? 'Sem descrição cadastrada.',
                            180
                        ) }}
                    </p>

                </div>

                <div class="content-actions">

                    <a
                        href="{{ route('admin.conteudo.edit', [$tipo, $item->id]) }}"
                        class="btn secondary"
                    >
                        Editar
                    </a>

                    @if (!$protegido)

                        <form
                            method="POST"
                            action="{{ route('admin.conteudo.destroy', [$tipo, $item->id]) }}"
                            onsubmit="return confirm('Excluir este conteúdo e seus comentários e favoritos vinculados? Esta ação é permanente.')"
                        >

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn">
                                Excluir
                            </button>

                        </form>

                    @else

                        <span class="muted">Protegido</span>

                    @endif

                </div>

            </article>

        @empty

            <div class="panel empty" style="grid-column: 1 / -1">

                <h2>Nenhum conteúdo encontrado</h2>

                <p>Cadastre um novo conteúdo ou altere a pesquisa.</p>

            </div>

        @endforelse

    </section>

    @if ($itens->hasPages())

        <div class="pagination">

            @if (!$itens->onFirstPage())

                <a href="{{ $itens->previousPageUrl() }}" class="btn secondary">
                    ← Anterior
                </a>

            @endif

            <span class="muted">
                {{ $itens->currentPage() }} / {{ $itens->lastPage() }}
            </span>

            @if ($itens->hasMorePages())

                <a href="{{ $itens->nextPageUrl() }}" class="btn secondary">
                    Próxima →
                </a>

            @endif

        </div>

    @endif

@endsection