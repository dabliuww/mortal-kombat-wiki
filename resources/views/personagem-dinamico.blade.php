<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $personagem->nome }} | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #0b0b0d;
            color: #f1eee9;
            font-family: Arial, Helvetica, sans-serif;
        }

        header {
            min-height: 82px;
            padding: 20px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: #101012;
            border-bottom: 1px solid #342126;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: var(--accent, #d64a52);
        }

        nav {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        nav a {
            color: #bbb;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 1px;
        }

        nav a:hover,
        nav a.active {
            color: var(--accent, #d64a52);
        }

        .hero {
            background:
                radial-gradient(
                    ellipse at 75% 45%,
                    color-mix(in srgb, var(--accent) 16%, transparent),
                    transparent 55%
                ),
                #101012;

            border-bottom: 1px solid #342126;
        }

        .hero-inner {
            width: 84%;
            max-width: 1400px;
            min-height: 560px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 40px;
            padding: 60px 0;
        }

        .eyebrow {
            color: var(--accent, #d64a52);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(42px, 7vw, 85px);
            text-transform: uppercase;
            overflow-wrap: anywhere;
            margin: 20px 0;
            line-height: 1.05;
        }

        .hero h2 {
            font-size: 19px;
            color: #aaa;
            font-weight: normal;
            margin-bottom: 30px;
        }

        .hero-image {
            height: 470px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 0 30px #000);
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .detail {
            border-left: 2px solid var(--accent, #d64a52);
            padding: 12px 18px;
            background: rgba(255,255,255,.025);
        }

        .detail strong {
            display: block;
            color: var(--accent, #d64a52);
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .detail span {
            color: #ddd;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 35px;
        }

        .profile-btn {
            display: inline-block;
            padding: 15px 20px;
            background: var(--accent, #d64a52);
            border: 1px solid var(--accent, #d64a52);
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
        }

        .profile-btn:hover {
            background: var(--accent, #d64a52);
        }

        .profile-btn.secondary {
            background: transparent;
            color: #ddd;
            border-color: #444;
        }

        .profile-content {
            width: 84%;
            max-width: 1100px;
            margin: 70px auto;
        }

        .profile-section {
            padding: 35px;
            background: #151517;
            border: 1px solid #30272a;
            border-left: 3px solid var(--accent, #d64a52);
            margin-bottom: 25px;
        }

        .profile-section h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .profile-section p {
            color: #bbb;
            line-height: 1.9;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .empty-image {
            color: #777;
            text-align: center;
        }

        .profile-alert {
            padding: 15px;
            margin-bottom: 25px;
            background: #18251c;
            border: 1px solid #36553d;
            color: #b9dfc1;
        }

        footer {
            margin-top: 70px;
            padding: 35px 8%;
            text-align: center;
            color: #777;
            font-size: 11px;
            letter-spacing: 2px;
            border-top: 1px solid #292124;
        }

        @media (max-width: 850px) {
            header {
                flex-direction: column;
            }

            nav {
                justify-content: center;
                gap: 18px;
            }

            .hero-inner {
                width: 90%;
                grid-template-columns: 1fr;
            }

            .hero-image {
                height: 350px;
                grid-row: 1;
            }

            .profile-content {
                width: 90%;
            }

            .profile-section {
                padding: 24px;
            }
        }
    
        /* CONTEUDO ENCICLOPEDICO */

        .wiki-layout {
            width: 84%;
            max-width: 1100px;
            margin: 70px auto;
            display: grid;
            grid-template-columns: minmax(0, 2.15fr) minmax(0, 1fr);
            gap: 60px;
            align-items: start;
        }

        .wiki-section {
            margin-bottom: 60px;
        }

        .wiki-section-label {
            display: block;
            color: var(--accent, #d64a52);
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 4px;
            margin-bottom: 5px;
        }

        .wiki-section h2 {
            font-size: 28px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid color-mix(in srgb, var(--accent) 22%, #181818);
        }

        .wiki-section p {
            color: #c1bcb8;
            font-size: 14px;
            line-height: 1.95;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .wiki-powers {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .wiki-power {
            background: #181516;
            border: 1px solid color-mix(in srgb, var(--accent) 22%, #181818);
            padding: 23px;
        }

        .wiki-power h3 {
            color: var(--accent, #d64a52);
            font-size: 15px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .wiki-sidebar {
            background: #181516;
            border: 1px solid color-mix(in srgb, var(--accent) 22%, #181818);
            padding: 25px;
        }

        .wiki-sidebar h2 {
            font-size: 16px;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .wiki-info {
            padding: 16px 0;
            border-bottom: 1px solid color-mix(in srgb, var(--accent) 22%, #181818);
        }

        .wiki-info:last-child {
            border-bottom: none;
        }

        .wiki-info strong {
            display: block;
            color: #968781;
            font-size: 10px;
            font-weight: normal;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
        }

        .wiki-info span {
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .wiki-comments {
            width: 84%;
            max-width: 1100px;
            margin: 0 auto;
        }

        @media (max-width: 850px) {
            .wiki-layout {
                width: 90%;
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .wiki-sidebar {
                grid-row: 1;
            }

            .wiki-comments {
                width: 90%;
            }
        }

        @media (max-width: 500px) {
            .wiki-powers {
                grid-template-columns: 1fr;
            }
        }

    
        .wiki-games {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .wiki-game {
            padding: 12px 17px;
            color: var(--accent);
            background: color-mix(
                in srgb,
                var(--accent) 7%,
                #141414
            );
            border: 1px solid color-mix(
                in srgb,
                var(--accent) 30%,
                #181818
            );
            font-size: 12px;
            font-weight: bold;
        }

        .wiki-power .power-description {
            margin-top: 12px;
            font-size: 13px;
            line-height: 1.8;
        }

        .profile-btn:not(.secondary) {
            background: color-mix(
                in srgb,
                var(--accent) 18%,
                #111
            );
            border-color: var(--accent);
            color: #fff;
        }

        .profile-btn:not(.secondary):hover {
            background: color-mix(
                in srgb,
                var(--accent) 35%,
                #111
            );
        }

    
        .wiki-power {
            padding: 23px;
            text-align: left;
        }

        .wiki-power .power-description {
            margin: 10px 0 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.8;
            white-space: normal;
            text-align: left;
            color: #b8b5b2;
        }

        .hero h2.hero-title {
            color: var(--accent);
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .hero-real-name {
            color: #aaa;
            font-size: 16px;
            margin-bottom: 25px;
        }

        @media (max-width: 600px) {
            .hero h2.hero-title {
                font-size: 20px;
            }
        }
</style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

@php
    $corTema = preg_match(
        '/^#[0-9a-fA-F]{6}$/',
        $personagem->cor ?? ''
    ) ? $personagem->cor : '#d64a52';
@endphp

<body style="--accent: {{ $corTema }}">

<x-wiki-header />

<main>

    <section class="hero">

        <div class="hero-inner">

            <div>

                <span class="eyebrow">
                    ARQUIVO DE PERSONAGENS
                </span>

                <h1>{{ $personagem->nome }}</h1>

                @if ($personagem->titulo)
                    <h2 class="hero-title">
                        {{ $personagem->titulo }}
                    </h2>
                @endif

                @if ($personagem->nome_completo &&
                     $personagem->nome_completo !== $personagem->nome)
                    <p class="hero-real-name">
                        {{ $personagem->nome_completo }}
                    </p>
                @endif

                <div class="details">

                    <div class="detail">
                        <strong>REINO</strong>
                        <span>{{ $personagem->reino ?? 'Não informado' }}</span>
                    </div>

                    <div class="detail">
                        <strong>AFILIAÇÃO</strong>
                        <span>{{ $personagem->afiliacao ?? 'Não informada' }}</span>
                    </div>

                    <div class="detail">
                        <strong>ORIGEM</strong>
                        <span>{{ $personagem->origem ?? 'Não informada' }}</span>
                    </div>

                </div>

                <div class="actions">

                    <a href="{{ url('/personagens') }}"
                       class="profile-btn secondary">
                        VOLTAR AO CATÁLOGO
                    </a>

                    @auth

                        <form method="POST"
                              action="{{ route(
                                  $ehFavorito
                                      ? 'favorites.destroy'
                                      : 'favorites.store',
                                  [
                                      'type' => 'personagem',
                                      'id' => $personagem->id
                                  ]
                              ) }}">

                            @csrf

                            @if ($ehFavorito)
                                @method('DELETE')
                            @endif

                            <button type="submit" class="profile-btn">
                                {{ $ehFavorito
                                    ? '♥ REMOVER DOS FAVORITOS'
                                    : '♡ ADICIONAR AOS FAVORITOS' }}
                            </button>

                        </form>

                        @if (auth()->user()->isAdmin())

                            <a href="{{ route(
                                'admin.conteudo.edit',
                                ['personagens', $personagem->id, 'retorno' => 'perfil']
                            ) }}" class="profile-btn secondary">
                                EDITAR PERSONAGEM
                            </a>

                        @endif

                    @else

                        <a href="{{ route('login') }}"
                           class="profile-btn">
                            ENTRE PARA FAVORITAR
                        </a>

                    @endauth

                </div>

            </div>

            <div class="hero-image">

                @if ($personagem->imagemUrl())

                    <img src="{{ $personagem->imagemUrl() }}"
                         alt="{{ $personagem->nome }}"
                         onerror="this.hidden=true">

                @else

                    <p class="empty-image">
                        Imagem ainda não cadastrada.
                    </p>

                @endif

            </div>

        </div>

    </section>

        <div class="wiki-layout">

                <div class="wiki-main">

            @if (session('success'))
                <div class="profile-alert">
                    {{ session('success') }}
                </div>
            @endif

            <section class="wiki-section">

                <span class="wiki-section-label">
                    01 · VISÃO GERAL
                </span>

                <h2>Biografia</h2>

                <p>{{ $personagem->biografia ?: 'Biografia ainda não cadastrada.' }}</p>

            </section>

            <section class="wiki-section">

                <span class="wiki-section-label">
                    02 · TRAJETÓRIA
                </span>

                <h2>História</h2>

                <p>{{ $personagem->historia ?: 'História ainda não cadastrada.' }}</p>

            </section>

            <section class="wiki-section">

                <span class="wiki-section-label">
                    03 · COMBATE
                </span>

                <h2>Habilidades e poderes</h2>

                @php
                    $textoHabilidades = $personagem->habilidades ?? '';

                    $separador = str_contains($textoHabilidades, ':')
                        ? '/\r\n|\r|\n/u'
                        : '/[\r\n,;]+/u';

                    $habilidades = array_filter(
                        array_map(
                            'trim',
                            preg_split($separador, $textoHabilidades)
                        )
                    );
                @endphp

                @if (count($habilidades))

                    <div class="wiki-powers">

                        @foreach ($habilidades as $habilidade)

                            @php
                                $partes = explode(':', $habilidade, 2);
                            @endphp

                            <article class="wiki-power">

                                <h3>{{ trim($partes[0]) }}</h3>

                                @if (isset($partes[1]))

                                    <p class="power-description">
                                        {{ trim($partes[1]) }}
                                    </p>

                                @endif

                            </article>

                        @endforeach

                    </div>

                @else

                    <p>Habilidades ainda não cadastradas.</p>

                @endif

            </section>

            <section class="wiki-section">

                <span class="wiki-section-label">
                    04 · FRANQUIA
                </span>

                <h2>Aparições nos jogos</h2>

                @php
                    $aparicoes = array_filter(
                        array_map(
                            'trim',
                            preg_split(
                                '/[\r\n;]+/u',
                                $personagem->aparicoes ?? ''
                            )
                        )
                    );
                @endphp

                @if (count($aparicoes))

                    <div class="wiki-games">

                        @foreach ($aparicoes as $jogo)

                            <span class="wiki-game">
                                {{ $jogo }}
                            </span>

                        @endforeach

                    </div>

                @else

                    <p>Aparições ainda não cadastradas.</p>

                @endif

            </section>

        </div>
<aside class="wiki-sidebar">

            <h2>INFORMAÇÕES</h2>

            @foreach ([
                'NOME VERDADEIRO' => $personagem->nome_completo,
                'ALCUNHA' => $personagem->nome,
                'AFILIAÇÃO' => $personagem->afiliacao,
                'REINO' => $personagem->reino,
                'ORIGEM' => $personagem->origem,
                'AFINIDADE' => $personagem->afinidade,
                'PRINCIPAL RIVAL' => $personagem->rival,
                'FRANQUIA' => 'Mortal Kombat'
            ] as $rotulo => $valor)

                <div class="wiki-info">

                    <strong>{{ $rotulo }}</strong>

                    <span>{{ $valor ?: 'Não informado' }}</span>

                </div>

            @endforeach

                    @foreach (preg_split('/\R/u', (string) $personagem->informacoes_extras) as $linha)
                @php
                    $infoExtra = explode(':', $linha, 2);
                @endphp

                @if (count($infoExtra) === 2 && trim($infoExtra[1]) !== '')
                    <div class="wiki-info">
                        <strong>{{ trim($infoExtra[0]) }}</strong>
                        <span>{{ trim($infoExtra[1]) }}</span>
                    </div>
                @endif
            @endforeach
        </aside>

    </div>

</main>

<div class="wiki-comments">
    <x-comentarios :item="$personagem" tipo="personagem" />
</div>


<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>