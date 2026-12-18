
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Contribuição | Mortal Kombat Wiki</title>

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
            max-width: 850px;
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
            margin-bottom: 12px;
        }

        .descricao {
            color: #aaa;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .aviso {
            background: rgba(181, 18, 32, .08);
            border: 1px solid #51252a;
            border-left: 4px solid #b51220;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .aviso strong {
            display: block;
            color: #ff4545;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .aviso p {
            color: #bbb;
            font-size: 14px;
            line-height: 1.7;
        }

        .formulario {
            background: #1d1d1d;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 30px;
        }

        .campo {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #eee;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .obrigatorio {
            color: #ff4545;
        }

        input,
        select,
        textarea {
            width: 100%;
            background: #141414;
            border: 1px solid #3a3a3a;
            border-radius: 7px;
            padding: 14px;
            color: #eee;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
            color-scheme: dark;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #d71920;
            box-shadow: 0 0 0 3px rgba(215, 25, 32, .1);
        }

        textarea {
            min-height: 220px;
            resize: vertical;
            line-height: 1.7;
        }

        input::placeholder,
        textarea::placeholder {
            color: #777;
        }

        .ajuda {
            display: block;
            margin-top: 9px;
            color: #999;
            font-size: 12px;
            line-height: 1.6;
        }

        .erro {
            display: block;
            color: #ff6666;
            font-size: 13px;
            margin-top: 9px;
        }

        .acoes {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
            padding-top: 20px;
            border-top: 1px solid #333;
        }

        .cancelar {
            display: inline-block;
            padding: 13px 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid #444;
            border-radius: 7px;
            transition: .2s;
        }

        .cancelar:hover {
            color: #fff;
            border-color: #777;
        }

        .enviar {
            padding: 14px 22px;
            background: #b51220;
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .enviar:hover {
            background: #d71920;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 5%;
            }

            h1 {
                font-size: 28px;
            }

            .formulario {
                padding: 20px;
            }

            .acoes {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .cancelar,
            .enviar {
                text-align: center;
                width: 100%;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <main class="container">

        <a href="{{ route('contribuicoes.index') }}" class="voltar">
            ← Voltar às minhas contribuições
        </a>

        <h1>Nova Contribuição</h1>

        <p class="descricao">
            Compartilhe seus conhecimentos e ajude a melhorar
            a Mortal Kombat Wiki.
        </p>

        <section class="aviso">

            <strong>Antes de enviar</strong>

            <p>
                Todas as contribuições serão analisadas pela administração.
                Procure fornecer informações corretas, claras e, sempre
                que possível, acompanhadas de fontes confiáveis.
            </p>

        </section>

        <form
            action="{{ route('contribuicoes.store') }}"
            method="POST"
            class="formulario">

            @csrf

            <div class="campo">

                <label for="tipo">
                    Tipo de contribuição
                    <span class="obrigatorio">*</span>
                </label>

                <select id="tipo" name="tipo" required>

                    <option value="" disabled @selected(!old('tipo'))>
                        Selecione uma opção
                    </option>

                    <option value="sugestao" @selected(old('tipo') === 'sugestao')>
                        Sugestão de melhoria
                    </option>

                    <option value="correcao" @selected(old('tipo') === 'correcao')>
                        Correção de informação
                    </option>

                    <option value="novo_conteudo" @selected(old('tipo') === 'novo_conteudo')>
                        Novo conteúdo
                    </option>

                </select>

                @error('tipo')
                    <span class="erro">{{ $message }}</span>
                @enderror

            </div>

            <div class="campo">

                <label for="titulo">
                    Título
                    <span class="obrigatorio">*</span>
                </label>

                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    value="{{ old('titulo') }}"
                    placeholder="Ex.: Correção na história de Scorpion"
                    minlength="5"
                    maxlength="150"
                    required>

                <span class="ajuda">
                    Resuma sua contribuição em um título objetivo.
                </span>

                @error('titulo')
                    <span class="erro">{{ $message }}</span>
                @enderror

            </div>

            <div class="campo">

                <label for="descricao">
                    Descrição da contribuição
                    <span class="obrigatorio">*</span>
                </label>

                <textarea
                    id="descricao"
                    name="descricao"
                    placeholder="Explique o que deseja adicionar, corrigir ou melhorar..."
                    minlength="10"
                    maxlength="5000"
                    required>{{ old('descricao') }}</textarea>

                <span class="ajuda">
                    Identifique a página ou personagem relacionado,
                    explique sua contribuição e inclua fontes, se possível.
                    Máximo de 5.000 caracteres.
                </span>

                @error('descricao')
                    <span class="erro">{{ $message }}</span>
                @enderror

            </div>

            <div class="acoes">

                <a
                    href="{{ route('contribuicoes.index') }}"
                    class="cancelar">
                    Cancelar
                </a>

                <button type="submit" class="enviar">
                    Enviar contribuição
                </button>

            </div>

        </form>

    </main>

</body>
</html>
