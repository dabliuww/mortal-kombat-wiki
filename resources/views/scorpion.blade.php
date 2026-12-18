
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

        body {
            background: #0c0c0d;
            color: #eee9e3;
            font-family: Arial, sans-serif;
        }

        header {
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            background: #141414;
            border-bottom: 1px solid #302326;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: #b8323b;
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            color: #aaa5a0;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
        }

        nav a:hover {
            color: #d64a52;
        }

        .breadcrumb {
            padding: 22px 6%;
            color: #77716d;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #c3444d;
            text-decoration: none;
        }

        .hero {
            margin: 0 6%;
            min-height: 560px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 75% 45%, #852e2455, transparent 55%),
                linear-gradient(110deg, #1b1412, #090909);
            border: 1px solid #382629;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #111 0%,
                #111e 35%,
                transparent 100%
            );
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
            color: #d64a52;
            font-size: 11px;
            letter-spacing: 5px;
        }

        .hero h1 {
            font-size: clamp(55px, 8vw, 100px);
            margin: 18px 0;
            letter-spacing: 3px;
        }

        .hero-subtitle {
            color: #d5b4a5;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero-description {
            color: #aaa09a;
            line-height: 1.8;
            font-size: 14px;
            max-width: 390px;
        }

        .hero-tag {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 15px;
            border: 1px solid #8e343a;
            color: #e0b4ac;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .content {
            max-width: 1250px;
            margin: 65px auto;
            padding: 0 6%;
            display: grid;
            grid-template-columns: 1fr 310px;
            gap: 55px;
        }

        .section {
            margin-bottom: 55px;
        }

        .section-label {
            color: #c3444d;
            font-size: 11px;
            letter-spacing: 4px;
            margin-bottom: 12px;
        }

        .section h2 {
            font-size: 27px;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #342629;
        }

        .section p {
            color: #aaa39e;
            font-size: 14px;
            line-height: 2;
            margin-bottom: 15px;
        }

        .info-card {
            background: #151313;
            border: 1px solid #382629;
            padding: 25px;
            height: fit-content;
        }

        .info-card h3 {
            font-size: 16px;
            letter-spacing: 2px;
            margin-bottom: 22px;
            color: #e5d8d1;
        }

        .info-row {
            padding: 14px 0;
            border-bottom: 1px solid #302729;
        }

        .info-row small {
            display: block;
            color: #887e79;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .info-row strong {
            font-size: 13px;
            font-weight: normal;
            color: #eee5df;
        }

        .abilities {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .ability {
            background: #171414;
            border: 1px solid #382629;
            padding: 22px;
        }

        .ability h3 {
            color: #d85a52;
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
            background: #191515;
            border: 1px solid #382629;
            color: #c9bdb7;
            font-size: 12px;
        }

        footer {
            padding: 25px;
            text-align: center;
            color: #68625e;
            border-top: 1px solid #292323;
            font-size: 11px;
        }

        @media (max-width: 850px) {
            .content {
                grid-template-columns: 1fr;
            }

            .hero {
                min-height: 600px;
            }

            .hero-image {
                opacity: .45;
                width: 100%;
            }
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

            .hero-content {
                padding: 30px;
            }

            .abilities {
                grid-template-columns: 1fr;
            }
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

    <img
        class="hero-image"
        src="{{ asset($personagem->imagem) }}"
        alt="{{ $personagem->nome }}">

    <div class="hero-content">

        <small class="eyebrow">BIOGRAFIA DO GUERREIRO</small>

        <h1>{{ strtoupper($personagem->nome) }}</h1>

        <p class="hero-subtitle">
            O espectro do fogo
        </p>

        <p class="hero-description">
            Um dos guerreiros mais emblemáticos de Mortal Kombat.
            Marcado pela tragédia e movido pela busca por justiça,
            {{ $personagem->nome }} tornou-se uma figura central na história da franquia.
        </p>

        <div class="hero-tag">
            SHIRAI RYU · {{ strtoupper($personagem->reino) }}
        </div>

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
                Ao longo da franquia, sua relação com Sub-Zero e com o clã
                Lin Kuei ocupa um papel importante em sua história.
                Apesar de frequentemente ser retratado como um guerreiro
                consumido pela raiva, {{ $personagem->nome }} também demonstra honra
                e capacidade de mudar seu caminho.
            </p>

        </section>

        <section class="section">

            <small class="section-label">02 · TRAJETÓRIA</small>

            <h2>História</h2>

            <p>
                Hanzo Hasashi foi um dos principais guerreiros do Shirai Ryu.
                Após acontecimentos trágicos envolvendo sua família e seu clã,
                sua história passou a ser marcada por uma busca por justiça.
            </p>

            <p>
                Sua transformação em Scorpion o colocou em uma jornada
                que atravessa diferentes conflitos e gerações da franquia.
                Com o passar do tempo, sua relação com antigos rivais
                também passou por mudanças importantes.
            </p>

            <p>
                Dependendo da linha temporal, sua origem e seu papel
                apresentam diferenças, fazendo dele um dos personagens
                mais interessantes de acompanhar na série.
            </p>

        </section>

        <section class="section">

            <small class="section-label">03 · COMBATE</small>

            <h2>Habilidades e poderes</h2>

            <div class="abilities">

                <div class="ability">
                    <h3>Manipulação do fogo</h3>
                    <p>
                        {{ $personagem->habilidades }}
                    </p>
                </div>

                <div class="ability">
                    <h3>Lança</h3>
                    <p>
                        Sua arma mais característica é utilizada
                        para alcançar e puxar adversários.
                    </p>
                </div>

                <div class="ability">
                    <h3>Combate ninja</h3>
                    <p>
                        Possui treinamento em técnicas de luta,
                        movimentação e combate corpo a corpo.
                    </p>
                </div>

                <div class="ability">
                    <h3>Resistência sobrenatural</h3>
                    <p>
                        Sua natureza espectral está associada
                        a capacidades além das humanas.
                    </p>
                </div>

            </div>

        </section>

        <section class="section">

            <small class="section-label">04 · FRANQUIA</small>

            <h2>Aparições</h2>

            <div class="games">
                <div class="game-tag">Mortal Kombat (1992)</div>
                <div class="game-tag">Mortal Kombat II</div>
                <div class="game-tag">Mortal Kombat 3</div>
                <div class="game-tag">Mortal Kombat 4</div>
                <div class="game-tag">Mortal Kombat X</div>
                <div class="game-tag">Mortal Kombat 11</div>
                <div class="game-tag">Mortal Kombat 1 (2023)</div>
            </div>

        </section>

    </div>

    <aside class="info-card">

        <h3>INFORMAÇÕES</h3>

        <div class="info-row">
            <small>NOME VERDADEIRO</small>
            <strong>{{ $personagem->nome_completo }}</strong>
        </div>

        <div class="info-row">
            <small>ALCUNHA</small>
            <strong>{{ $personagem->nome }}</strong>
        </div>

        <div class="info-row">
            <small>CLÃ</small>
            <strong>Shirai Ryu</strong>
        </div>

        <div class="info-row">
            <small>REINO</small>
            <strong>{{ $personagem->reino }}</strong>
        </div>

        <div class="info-row">
            <small>AFINIDADE</small>
            <strong>Fogo</strong>
        </div>

        <div class="info-row">
            <small>PRINCIPAL RIVAL</small>
            <strong>Sub-Zero</strong>
        </div>

        <div class="info-row">
            <small>FRANQUIA</small>
            <strong>Mortal Kombat</strong>
        </div>

    </aside>

</main>

<x-comentarios :item="$personagem" tipo="personagem" />


<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>
