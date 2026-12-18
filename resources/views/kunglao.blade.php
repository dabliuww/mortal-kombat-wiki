
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $personagem->nome }} | Mortal Kombat Wiki</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #0c0d10;
            color: #eeeef2;
            font-family: Arial, sans-serif;
        }

        header {
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            background: #141516;
            border-bottom: 2px solid #a77b2d;
        }

        .logo { font-size: 21px; font-weight: bold; letter-spacing: 2px; }
        .logo span { color: #e0b64f; }

        nav { display: flex; gap: 30px; }
        nav a {
            color: #aaa5a0;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
        }
        nav a:hover { color: #f0cf78; }

        .breadcrumb {
            padding: 22px 6%;
            color: #77716d;
            font-size: 12px;
        }
        .breadcrumb a { color: #e0b64f; text-decoration: none; }

        .hero {
            margin: 0 6%;
            min-height: 560px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 75% 45%, #b88b3b44, transparent 55%),
                linear-gradient(110deg, #211b10, #090a0c);
            border: 2px solid #a77b2d;
            box-shadow: 0 0 25px #a77b2d22;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #111 0%, #111e 35%, transparent 100%);
            pointer-events: none;
        }

        .hero-image {
            position: absolute;
            right: 0;
            bottom: 0;
            height: 100%;
            width: 65%;
            object-fit: contain;
            object-position: right bottom;
            filter: drop-shadow(0 0 35px #000);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 55px;
            max-width: 560px;
        }

        .eyebrow {
            color: #e0b64f;
            font-size: 11px;
            letter-spacing: 5px;
        }

        .hero h1 {
            font-size: clamp(55px, 8vw, 100px);
            margin: 18px 0;
            letter-spacing: 3px;
        }

        .hero-subtitle {
            color: #f0cf78;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero-description {
            color: #aaa99d;
            line-height: 1.8;
            font-size: 14px;
            max-width: 390px;
        }

        .hero-tag {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 15px;
            border: 1px solid #c39742;
            color: #f0cf78;
            font-size: 10px;
            letter-spacing: 2px;
            background: #a77b2d15;
        }

        .content {
            max-width: 1250px;
            margin: 65px auto;
            padding: 0 6%;
            display: grid;
            grid-template-columns: 1fr 310px;
            gap: 55px;
        }

        .section { margin-bottom: 55px; }

        .section-label {
            color: #e0b64f;
            font-size: 11px;
            letter-spacing: 4px;
            margin-bottom: 12px;
        }

        .section h2 {
            font-size: 27px;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #a77b2d;
        }

        .section p {
            color: #aaa99d;
            font-size: 14px;
            line-height: 2;
            margin-bottom: 15px;
        }

        .info-card {
            background: #19160f;
            border: 1px solid #a77b2d;
            padding: 25px;
            height: fit-content;
        }

        .info-card h3 {
            font-size: 16px;
            letter-spacing: 2px;
            margin-bottom: 22px;
            color: #f0cf78;
        }

        .info-row {
            padding: 14px 0;
            border-bottom: 1px solid #574629;
        }

        .info-row small {
            display: block;
            color: #d0a747;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .info-row strong {
            font-size: 13px;
            font-weight: normal;
            color: #eee9d9;
        }

        .abilities {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .ability {
            background: #19160f;
            border: 1px solid #806333;
            padding: 22px;
        }

        .ability h3 {
            color: #f0cf78;
            font-size: 15px;
            margin-bottom: 10px;
        }

        .ability p {
            margin: 0;
            font-size: 12px;
            line-height: 1.7;
        }

        .games {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .game-tag {
            padding: 12px 17px;
            background: #19160f;
            border: 1px solid #806333;
            color: #e5c879;
            font-size: 12px;
        }

        footer {
            padding: 25px;
            text-align: center;
            color: #68625e;
            border-top: 1px solid #806333;
            font-size: 11px;
        }

        @media (max-width: 850px) {
            .content { grid-template-columns: 1fr; }
            .hero { min-height: 600px; }
            .hero-image { opacity: .45; width: 100%; }
        }

        @media (max-width: 600px) {
            header {
                height: auto;
                padding: 22px;
                flex-direction: column;
                gap: 20px;
            }

            nav {
                gap: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-content { padding: 30px; }
            .abilities { grid-template-columns: 1fr; }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

<x-wiki-header />

@if (auth()->user()?->isAdmin())

    <div class="mk-admin-actions"
         id="mkProfileAdmin"
         style="width:88%;margin:22px auto;">

        <a href="{{ route('admin.conteudo.edit', [
            'tipo' => 'personagens',
            'id' => $personagem->id,
            'retorno' => 'perfil'
        ]) }}" class="mk-admin-action">
            EDITAR PERSONAGEM
        </a>

    </div>

@endif

<div class="breadcrumb">
    <a href="/">Início</a> /
    <a href="/personagens">Personagens</a> /
    {{ $personagem->nome }}
</div>

<section class="hero">
    <img class="hero-image" src="{{ asset($personagem->imagem) }}" alt="{{ $personagem->nome }}">

    <div class="hero-content">
        <small class="eyebrow">BIOGRAFIA DO GUERREIRO</small>
        <h1>{{ strtoupper($personagem->nome) }}</h1>
        <p class="hero-subtitle">O monge do chapéu afiado</p>

        <p class="hero-description">
            Guerreiro Shaolin e descendente do Grande Kung Lao,
            conhecido por sua disciplina, velocidade e pelo chapéu
            de lâmina que utiliza como arma.
        </p>

        <div class="hero-tag">GUERREIRO SHAOLIN · {{ strtoupper($personagem->reino) }}</div>
    </div>
</section>

<main class="content">
    <div class="main-content">

        <section class="section">
            <small class="section-label">01 · VISÃO GERAL</small>
            <h2>Biografia</h2>

            <p>
                {{ $personagem->historia }}
            </p>

            <p>
                Apesar de sua confiança e personalidade competitiva,
                Kung Lao demonstra grande lealdade aos seus aliados
                e dedicação ao treinamento.
            </p>
        </section>

        <section class="section">
            <small class="section-label">02 · TRAJETÓRIA</small>
            <h2>História</h2>

            <p>
                Ao lado de Liu Kang, Kung Lao participa de diversos
                conflitos que ameaçam o Plano Terreno e os demais reinos.
            </p>

            <p>
                Sua história é marcada pelo desejo de honrar o legado
                de sua família e provar seu valor como guerreiro.
            </p>

            <p>
                Em Mortal Kombat 11, continua atuando ao lado dos
                defensores do Plano Terreno durante a crise temporal
                provocada por Kronika.
            </p>
        </section>

        <section class="section">
            <small class="section-label">03 · COMBATE</small>
            <h2>Habilidades e poderes</h2>

            <div class="abilities">
                <div class="ability">
                    <h3>Chapéu laminado</h3>
                    <p>{{ $personagem->habilidades }}</p>
                </div>

                <div class="ability">
                    <h3>Artes Shaolin</h3>
                    <p>Domina técnicas tradicionais de combate e disciplina corporal.</p>
                </div>

                <div class="ability">
                    <h3>Velocidade</h3>
                    <p>Executa movimentos ágeis e ataques rápidos.</p>
                </div>

                <div class="ability">
                    <h3>Teletransporte</h3>
                    <p>Em algumas versões, utiliza técnicas para se deslocar instantaneamente.</p>
                </div>
            </div>
        </section>

        <section class="section">
            <small class="section-label">04 · FRANQUIA</small>
            <h2>Aparições</h2>

            <div class="games">
                <div class="game-tag">Mortal Kombat II</div>
                <div class="game-tag">Mortal Kombat 3</div>
                <div class="game-tag">Mortal Kombat: Gold</div>
                <div class="game-tag">Mortal Kombat: Deadly Alliance</div>
                <div class="game-tag">Mortal Kombat (2011)</div>
                <div class="game-tag">Mortal Kombat X</div>
                <div class="game-tag">Mortal Kombat 11</div>
                <div class="game-tag">Mortal Kombat 1 (2023)</div>
            </div>
        </section>

    </div>

    <aside class="info-card">
        <h3>INFORMAÇÕES</h3>
        <div class="info-row"><small>NOME</small><strong>{{ $personagem->nome }}</strong></div>
        <div class="info-row"><small>TÍTULO</small><strong>Monge Shaolin</strong></div>
        <div class="info-row"><small>AFILIAÇÃO</small><strong>Ordem da Luz</strong></div>
        <div class="info-row"><small>REINO</small><strong>{{ $personagem->reino }}</strong></div>
        <div class="info-row"><small>ARMA</small><strong>Chapéu laminado</strong></div>
        <div class="info-row"><small>ALIADO IMPORTANTE</small><strong>Liu Kang</strong></div>
        <div class="info-row"><small>FRANQUIA</small><strong>Mortal Kombat</strong></div>
    </aside>
</main>

<x-comentarios :item="$personagem" tipo="personagem" />


<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>
