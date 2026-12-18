@extends('admin.layouts.gerenciamento')

@section('titulo', ($editando ? 'Editar ' : 'Cadastrar ') . $config['singular'])

@section('cabecalho')

    <a
        href="{{ match (old('retorno', request('retorno', 'admin'))) {
    'perfil' => $tipo === 'personagens' && $editando
        ? $item->perfilUrl()
        : url('/personagens'),
    'catalogo' => $tipo === 'personagens'
        ? url('/personagens') . ($editando ? '?selecionado=' . $item->id : '')
        : route('admin.conteudo.index', $tipo),
    default => route('admin.conteudo.index', $tipo)
} }}"
        class="voltar"
    >
        ← Voltar para {{ strtolower($config['titulo']) }}
    </a>

    <span class="header-label">CONTEÚDO DA WIKI</span>

    <h1>
        {{ $editando ? 'Editar' : 'Cadastrar' }}
        {{ strtolower($config['singular']) }}
    </h1>

    <p class="subtitle">
        Preencha as informações que serão exibidas na Wiki.
    </p>

@endsection

@section('conteudo')

    <style>
        .editor {
            max-width: 1000px;
        }

        .editor-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .editor-field {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .editor-field.full {
            grid-column: 1 / -1;
        }

        .editor-field label {
            color: #ddd;
            font-size: 14px;
            font-weight: bold;
        }

        .editor-field input,
        .editor-field textarea {
            width: 100%;
            background: #101012;
            color: #eee;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 14px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .editor-field textarea {
            min-height: 160px;
            resize: vertical;
            line-height: 1.7;
        }

        .editor-field input:focus,
        .editor-field textarea:focus {
            border-color: #b51220;
        }

        .editor-field input[readonly] {
            color: #888;
        }

        .field-error {
            color: #ff4545;
            font-size: 12px;
        }

        .editor-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #292929;
        }

        .image-preview {
            display: block;
            max-width: 100%;
            max-height: 240px;
            object-fit: contain;
            background: #101012;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 10px;
        }

        @media (max-width: 650px) {
            .editor-grid {
                grid-template-columns: 1fr;
            }
        }
    
        .editor-field input[type="color"] {
            height: 60px;
            padding: 6px;
            cursor: pointer;
        }

        .color-preview {
            --preview-color: #d64a52;
            background: #101012;
            border: 1px solid var(--preview-color);
            padding: 24px;
        }

        .color-preview small {
            color: var(--preview-color);
            font-size: 10px;
            letter-spacing: 3px;
        }

        .color-preview h2 {
            margin: 12px 0;
            text-transform: uppercase;
        }

        .color-line {
            height: 3px;
            width: 65px;
            background: var(--preview-color);
            margin-bottom: 15px;
        }

        #colorHex {
            color: var(--preview-color);
            font-family: monospace;
        }

    </style>

    <section class="panel editor">

        <form
            method="POST"
            action="{{ $editando
                ? route('admin.conteudo.update', [$tipo, $item->id])
                : route('admin.conteudo.store', $tipo) }}"
        >

            @csrf

            <input type="hidden"
                   name="retorno"
                   value="{{ old('retorno', request('retorno', 'admin')) }}">

            @if ($editando)
                @method('PUT')
            @endif

            <div class="editor-grid">

                @foreach ($config['campos'] as $campo => $info)

                    <div class="editor-field {{ $info[1] === 'textarea' || $campo === 'imagem' ? 'full' : '' }}">

                        <label for="{{ $campo }}">

                            {{ $info[0] }}

                            @if ($info[2])
                                <span class="red">*</span>
                            @endif

                        </label>

                        @if ($info[1] === 'textarea')

                            <textarea
                                id="{{ $campo }}"
                                name="{{ $campo }}"
                                maxlength="30000"
                                @required($info[2])
                            >{{ old($campo, $item->{$campo}) }}</textarea>

                        @else

                            <input
                                id="{{ $campo }}"
                                name="{{ $campo }}"
                                type="{{ $info[1] }}"
                                value="{{ old($campo, $item->{$campo} ?? ($campo === 'cor' ? '#d64a52' : '')) }}"
                                @required($info[2])
                                @readonly($protegido && $campo === 'nome')

                                @if ($info[1] === 'number')
                                    min="{{ $campo === 'ano' ? 1970 : 1 }}"
                                    max="{{ $campo === 'ano' ? 2100 : 9999 }}"
                                @else
                                    maxlength="255"
                                @endif
                            >

                        @endif

                        @if ($protegido && $campo === 'nome')

                            <p class="muted">
                                Nome vinculado à página personalizada.
                            </p>

                        @endif

                        @if ($campo === 'imagem')

                            <p class="muted">
                                Exemplo: /imagens/personagens/smoke.png
                                ou uma URL HTTPS.
                            </p>

                            @if ($item->imagem)

                                <img
                                    class="image-preview"
                                    src="{{ $item->imagem }}"
                                    alt="Imagem atual"
                                    onerror="this.hidden=true"
                                >

                            @endif

                        @endif

                        @if ($campo === 'cor')

                            <div class="color-preview" id="colorPreview">
                                <small>PRÉVIA DO PERSONAGEM</small>
                                <h2>{{ $item->nome ?? 'Novo personagem' }}</h2>
                                <div class="color-line"></div>
                                <span id="colorHex"></span>
                            </div>

                            <p class="muted">
                                Clique no seletor para escolher a cor temática.
                            </p>

                        @endif

                        @if ($campo === 'habilidades')

                            <p class="muted">
                                Uma habilidade por linha.
                                Use Nome: Descrição para criar cards completos.
                            </p>

                        @endif

                        @if ($campo === 'aparicoes')

                            <p class="muted">
                                Escreva um jogo por linha.
                            </p>

                        @endif

                        @error($campo)
                            <span class="field-error">{{ $message }}</span>
                        @enderror

                    </div>

                @endforeach

            </div>

            <div class="editor-actions">

                <button type="submit" class="btn">
                    {{ $editando ? 'Salvar alterações' : 'Cadastrar conteúdo' }}
                </button>

                <a
                    href="{{ match (old('retorno', request('retorno', 'admin'))) {
    'perfil' => $tipo === 'personagens' && $editando
        ? $item->perfilUrl()
        : url('/personagens'),
    'catalogo' => $tipo === 'personagens'
        ? url('/personagens') . ($editando ? '?selecionado=' . $item->id : '')
        : route('admin.conteudo.index', $tipo),
    default => route('admin.conteudo.index', $tipo)
} }}"
                    class="btn secondary"
                >
                    Cancelar
                </a>

            </div>

        </form>

    </section>


    <script>
        (() => {
            const input = document.getElementById('cor');
            const preview = document.getElementById('colorPreview');
            const hex = document.getElementById('colorHex');

            if (!input || !preview || !hex) return;

            function atualizarCor() {
                preview.style.setProperty(
                    '--preview-color',
                    input.value
                );

                hex.textContent = input.value.toUpperCase();
            }

            input.addEventListener('input', atualizarCor);
            atualizarCor();
        })();
    </script>

@endsection