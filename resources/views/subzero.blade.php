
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
            background: #12161c;
            border-bottom: 1px solid #263849;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: #579bd0;
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            color: #aaaeb5;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
        }

        nav a:hover {
            color: #72b9ed;
        }

        .breadcrumb {
            padding: 22px 6%;
            color: #777e87;
            font-size: 12px;
        }

        .breadcrumb a {
            color: #579bd0;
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
                radial-gradient(ellipse at 75% 45%, #205c8a55, transparent 55%),
                linear-gradient(110deg, #111a23, #090b0e);
            border: 1px solid #263849;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                #10151b 0%,
                #10151bee 35%,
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
            color: #72b9ed;
            font-size: 11px;
            letter-spacing: 5px;
        }

        .hero h1 {
            font-size: clamp(55px, 8vw, 100px);
            margin: 18px 0;
            letter-spacing: 3px;
        }

        .hero-subtitle {
            color: #a9cce4;
            font-size: 18px;
            margin-bottom: 25px;
        }

        .hero-description {
            color: #a0aab3;
            line-height: 1.8;
            font-size: 14px;
            max-width: 390px;
        }

        .hero-tag {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 15px;
            border: 1px solid #3979a8;
            color: #a9d7f5;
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
            color: #579bd0;
            font-size: 11px;
            letter-spacing: 4px;
            margin-bottom: 12px;
        }

        .section h2 {
            font-size: 27px;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 1px solid #263849;
        }

        .section p {
            color: #a0aab3;
            font-size: 14px;
            line-height: 2;
            margin-bottom: 15px;
        }

        .info-card {
            background: #12171d;
            border: 1px solid #263849;
            padding: 25px;
            height: fit-content;
        }

        .info-card h3 {
            font-size: 16px;
            letter-spacing: 2px;
            margin-bottom: 22px;
            color: #dceaf4;
        }

        .info-row {
            padding: 14px 0;
            border-bottom: 1px solid #263849;
        }

        .info-row small {
            display: block;
            color: #788b9b;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 7px;
        }

        .info-row strong {
            font-size: 13px;
            font-weight: normal;
            color: #e0e9ef;
        }

        .abilities {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .ability {
            background: #141b22;
            border: 1px solid #263849;
            padding: 22px;
        }

        .ability h3 {
            color: #72b9ed;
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
            background: #141b22;
            border: 1px solid #263849;
            color: #c5d4df;
            font-size: 12px;
        }

        footer {
            padding: 25px;
            text-align: center;
            color: #68737d;
            border-top: 1px solid #252e37;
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
            O mestre do gelo
        </p>

        <p class="hero-description">
            Um dos guerreiros mais reconhecidos de Mortal Kombat.
            Mestre das artes criomânticas, Sub-Zero é conhecido por
            sua disciplina, habilidades de combate e ligação com o
            lendário clã Lin Kuei.
        </p>

        <div class="hero-tag">
            LIN KUEI · CRIOMANCIA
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
                Integrante do clã Lin Kuei, Kuai Liang tornou-se um
                dos seus principais guerreiros e posteriormente assumiu
                uma posição de liderança. Sua história é marcada pela
                busca por honra, responsabilidade e proteção daqueles
                que considera seus aliados.
            </p>

        </section>

        <section class="section">

            <small class="section-label">02 · TRAJETÓRIA</small>

            <h2>História</h2>

            <p>
                Após a morte de seu irmão Bi-Han, Kuai Liang assumiu
                o manto de Sub-Zero. Ao longo de sua trajetória,
                passou a questionar os caminhos do Lin Kuei e os
                conflitos que envolviam o clã.
            </p>

            <p>
                Sua rivalidade com Scorpion é uma das relações mais
                conhecidas da franquia. Entretanto, os conflitos entre
                os dois guerreiros também deram espaço a momentos de
                respeito e cooperação.
            </p>

            <p>
                Em Mortal Kombat 11, Kuai Liang continua sendo uma
                figura importante entre os defensores do Plano Terreno,
                enfrentando ameaças que colocam diferentes reinos em risco.
            </p>

        </section>

        <section class="section">

            <small class="section-label">03 · COMBATE</small>

            <h2>Habilidades e poderes</h2>

            <div class="abilities">

                <div class="ability">
                    <h3>Criomancia</h3>
                    <p>
                        {{ $personagem->habilidades }}
                    </p>
                </div>

                <div class="ability">
                    <h3>Congelamento</h3>
                    <p>
                        Utiliza suas técnicas para congelar
                        adversários e limitar seus movimentos.
                    </p>
                </div>

                <div class="ability">
                    <h3>Combate ninja</h3>
                    <p>
                        Possui treinamento avançado em artes marciais,
                        furtividade e técnicas de combate.
                    </p>
                </div>

                <div class="ability">
                    <h3>Criação de armas</h3>
                    <p>
                        Consegue formar armas e estruturas de gelo
                        para utilizar em diferentes situações.
                    </p>
                </div>

            </div>

        </section>

        <section class="section">

            <small class="section-label">04 · FRANQUIA</small>

            <h2>Aparições</h2>

            <div class="games">
                <div class="game-tag">Mortal Kombat II</div>
                <div class="game-tag">Mortal Kombat 3</div>
                <div class="game-tag">Mortal Kombat 4</div>
                <div class="game-tag">Mortal Kombat: Deception</div>
                <div class="game-tag">Mortal Kombat X</div>
                <div class="game-tag">Mortal Kombat 11</div>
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
            <strong>Lin Kuei</strong>
        </div>

        <div class="info-row">
            <small>REINO</small>
            <strong>{{ $personagem->reino }}</strong>
        </div>

        <div class="info-row">
            <small>AFINIDADE</small>
            <strong>Gelo</strong>
        </div>

        <div class="info-row">
            <small>PRINCIPAL RIVAL</small>
            <strong>Scorpion</strong>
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
