
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisar Contribuição | Mortal Kombat Wiki</title>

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
            max-width: 1000px;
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

        .subtitulo {
            color: #999;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        /* PAINÉIS */

        .panel {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            padding: 22px 25px;
            border-bottom: 1px solid #292929;
        }

        .panel-header h2 {
            font-size: 18px;
        }

        .panel-body {
            padding: 25px;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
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

        /* INFORMAÇÕES */

        .titulo-contribuicao {
            font-size: 26px;
            line-height: 1.4;
            margin-bottom: 25px;
            overflow-wrap: anywhere;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-card {
            padding: 18px;
            background: #191919;
            border: 1px solid #303030;
            border-radius: 7px;
            overflow-wrap: anywhere;
        }

        .info-card span {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .info-card strong {
            color: #eee;
            font-size: 14px;
        }

        .section-title {
            color: #eee;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .descricao {
            background: #101010;
            border: 1px solid #292929;
            border-radius: 7px;
            padding: 22px;
            color: #ccc;
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        /* FORMULÁRIO */

        label {
            display: block;
            color: #ddd;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .orientacao {
            color: #888;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        textarea {
            display: block;
            width: 100%;
            min-height: 170px;
            resize: vertical;
            padding: 16px;
            background: #101010;
            border: 1px solid #353535;
            border-radius: 7px;
            color: #eee;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.7;
            outline: none;
            transition: .2s;
        }

        textarea:focus {
            border-color: #b51220;
            box-shadow: 0 0 0 3px rgba(181,18,32,.08);
        }

        textarea::placeholder {
            color: #666;
        }

        .contador {
            text-align: right;
            color: #888;
            font-size: 12px;
            margin-top: 8px;
        }

        .aviso {
            padding: 15px 18px;
            background: rgba(233,185,73,.06);
            border: 1px solid rgba(233,185,73,.2);
            border-left: 3px solid #e9b949;
            border-radius: 6px;
            color: #c8b98e;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 20px;
        }

        /* BOTÕES */

        .acoes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }

        .btn {
            padding: 15px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-aprovar {
            background: #173a28;
            border: 1px solid #286c45;
            color: #62df94;
        }

        .btn-aprovar:hover {
            background: #205237;
            border-color: #45c879;
        }

        .btn-recusar {
            background: #39191d;
            border: 1px solid #762a32;
            color: #ff626b;
        }

        .btn-recusar:hover {
            background: #512127;
            border-color: #ff4545;
        }

        /* MENSAGENS */

        .error {
            padding: 15px 18px;
            background: rgba(255,69,69,.08);
            border: 1px solid #702b32;
            border-radius: 7px;
            color: #ff7777;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .error ul {
            padding-left: 20px;
        }

        .review-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .sem-resposta {
            color: #888;
            font-size: 14px;
            font-style: italic;
        }

        footer {
            color: #666;
            font-size: 12px;
            text-align: center;
            padding: 20px 0 10px;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 650px) {
            body {
                padding: 25px 4%;
            }

            h1 {
                font-size: 26px;
            }

            .titulo-contribuicao {
                font-size: 22px;
            }

            .info-grid,
            .review-info,
            .acoes {
                grid-template-columns: 1fr;
            }

            .panel-body {
                padding: 20px;
            }

            .panel-header {
                padding: 18px 20px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <main class="container">

        <a
            href="{{ route('admin.contribuicoes.index') }}"
            class="voltar">

            ← Voltar às contribuições

        </a>

        <span class="header-label">
            GERENCIAMENTO DA COMUNIDADE
        </span>

        <h1>
            {{ $contribuicao->status === 'pendente'
                ? 'Analisar contribuição'
                : 'Detalhes da contribuição' }}
        </h1>

        <p class="subtitulo">
            Visualize as informações enviadas pela comunidade
            e acompanhe a análise administrativa.
        </p>

        @if (session('error'))

            <div class="error">
                {{ session('error') }}
            </div>

        @endif

        <!-- INFORMAÇÕES DA CONTRIBUIÇÃO -->

        <section class="panel">

            <header class="panel-header">

                <h2>
                    Contribuição #{{ $contribuicao->id }}
                </h2>

                <span class="status status-{{ $contribuicao->status }}">
                    {{ ucfirst($contribuicao->status) }}
                </span>

            </header>

            <div class="panel-body">

                <h2 class="titulo-contribuicao">
                    {{ $contribuicao->titulo }}
                </h2>

                <div class="info-grid">

                    <div class="info-card">

                        <span>Autor</span>

                        <strong>
                            {{ $contribuicao->user?->name ?? 'Usuário removido' }}
                        </strong>

                    </div>

                    <div class="info-card">

                        <span>Tipo de contribuição</span>

                        <strong>
                            {{ match ($contribuicao->tipo) {
                                'sugestao' => 'Sugestão',
                                'correcao' => 'Correção',
                                'novo_conteudo' => 'Novo conteúdo',
                                default => 'Outro'
                            } }}
                        </strong>

                    </div>

                    <div class="info-card">

                        <span>Data de envio</span>

                        <strong>
                            {{ $contribuicao->created_at->format('d/m/Y - H:i') }}
                        </strong>

                    </div>

                </div>

                <h3 class="section-title">
                    Descrição da contribuição
                </h3>

                <div class="descricao">{{ $contribuicao->descricao }}</div>

            </div>

        </section>

        <!-- FORMULÁRIO DE ANÁLISE -->

        @if ($contribuicao->status === 'pendente')

            <section class="panel">

                <header class="panel-header">

                    <h2>Análise administrativa</h2>

                </header>

                <div class="panel-body">

                    @if ($errors->any())

                        <div class="error">

                            <ul>

                                @foreach ($errors->all() as $erro)

                                    <li>{{ $erro }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form
                        action="{{ route('admin.contribuicoes.update', $contribuicao->id) }}"
                        method="POST"
                        id="form-analise">

                        @csrf
                        @method('PUT')

                        <label for="resposta_admin">
                            Resposta ao usuário
                        </label>

                        <p class="orientacao">
                            Escreva uma resposta explicando a decisão.
                            Ela ficará disponível para o autor da contribuição.
                            Em caso de recusa, a justificativa é obrigatória.
                        </p>

                        <textarea
                            name="resposta_admin"
                            id="resposta_admin"
                            maxlength="2000"
                            placeholder="Escreva sua resposta administrativa...">{{ old('resposta_admin') }}</textarea>

                        <p class="contador">
                            <span id="contador">0</span>/2000 caracteres
                        </p>

                        <div class="aviso">
                            Atenção: após confirmar sua decisão,
                            esta contribuição não poderá ser analisada novamente.
                            A aprovação não altera automaticamente o conteúdo da Wiki.
                        </div>

                        <div class="acoes">

                            <button
                                type="submit"
                                name="status"
                                value="aprovada"
                                class="btn btn-aprovar">

                                ✓ Aprovar contribuição

                            </button>

                            <button
                                type="submit"
                                name="status"
                                value="recusada"
                                class="btn btn-recusar">

                                ✕ Recusar contribuição

                            </button>

                        </div>

                    </form>

                </div>

            </section>

        @else

            <!-- CONTRIBUIÇÃO JÁ ANALISADA -->

            <section class="panel">

                <header class="panel-header">

                    <h2>Resultado da análise</h2>

                    <span class="status status-{{ $contribuicao->status }}">
                        {{ ucfirst($contribuicao->status) }}
                    </span>

                </header>

                <div class="panel-body">

                    <div class="review-info">

                        <div class="info-card">

                            <span>Administrador responsável</span>

                            <strong>
                                {{ $contribuicao->revisor?->name ?? 'Administrador indisponível' }}
                            </strong>

                        </div>

                        <div class="info-card">

                            <span>Data da análise</span>

                            <strong>
                                {{ $contribuicao->revisado_em?->format('d/m/Y - H:i') ?? 'Não registrada' }}
                            </strong>

                        </div>

                    </div>

                    <h3 class="section-title">
                        Resposta administrativa
                    </h3>

                    @if ($contribuicao->resposta_admin)

                        <div class="descricao">{{ $contribuicao->resposta_admin }}</div>

                    @else

                        <p class="sem-resposta">
                            Nenhuma resposta adicional foi registrada.
                        </p>

                    @endif

                </div>

            </section>

        @endif

        <footer>
            Mortal Kombat Wiki &copy; {{ date('Y') }} — Área administrativa
        </footer>

    </main>

    <script>
        const resposta = document.getElementById('resposta_admin');
        const contador = document.getElementById('contador');
        const formulario = document.getElementById('form-analise');

        if (resposta && contador) {

            function atualizarContador() {
                contador.textContent = resposta.value.length;
            }

            resposta.addEventListener('input', atualizarContador);

            atualizarContador();
        }

        if (formulario) {

            formulario.addEventListener('submit', function (event) {

                const status = event.submitter?.value;

                if (status === 'recusada' && !resposta.value.trim()) {

                    event.preventDefault();

                    alert('Informe o motivo da recusa antes de continuar.');

                    resposta.focus();

                    return;
                }

                const mensagem = status === 'aprovada'
                    ? 'Deseja realmente aprovar esta contribuição?'
                    : 'Deseja realmente recusar esta contribuição?';

                if (!confirm(mensagem)) {
                    event.preventDefault();
                }

            });

        }
    </script>

</body>
</html>
