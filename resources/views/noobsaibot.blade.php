
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $personagem->nome }} | Mortal Kombat Wiki</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { background: #09090d; color: #eeeef2; font-family: Arial, sans-serif; }

        header {
            height: 78px; display: flex; align-items: center;
            justify-content: space-between; padding: 0 6%;
            background: #101014; border-bottom: 1px solid #392747;
        }

        .logo { font-size: 21px; font-weight: bold; letter-spacing: 2px; }
        .logo span { color: #76549a; }
        nav { display: flex; gap: 30px; }
        nav a { color: #aaa5b0; text-decoration: none; font-size: 12px; letter-spacing: 1px; }
        nav a:hover { color: #b8a0d0; }

        .breadcrumb { padding: 22px 6%; color: #77717d; font-size: 12px; }
        .breadcrumb a { color: #9572b5; text-decoration: none; }

        .hero {
            margin: 0 6%; min-height: 560px; position: relative;
            display: flex; align-items: center; overflow: hidden;
            background: radial-gradient(ellipse at 75% 45%, #76549a30, transparent 55%),
                        linear-gradient(110deg, #17131c, #08080b);
            border: 1px solid #563b70;
            box-shadow: 0 0 25px #563b7020;
        }

        .hero::after {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(90deg, #0c0b10 0%, #0c0b10ee 35%, transparent 100%);
            pointer-events: none;
        }

        .hero-image {
            position: absolute; right: 0; bottom: 0; height: 100%;
            width: 65%; object-fit: contain; object-position: right bottom;
            filter: drop-shadow(0 0 35px #000);
        }

        .hero-content { position: relative; z-index: 2; padding: 55px; max-width: 560px; }
        .eyebrow { color: #9572b5; font-size: 11px; letter-spacing: 5px; }
        .hero h1 { font-size: clamp(55px, 8vw, 100px); margin: 18px 0; letter-spacing: 3px; }
        .hero-subtitle { color: #b8b5c2; font-size: 18px; margin-bottom: 25px; }
        .hero-description { color: #aaa9b1; line-height: 1.8; font-size: 14px; max-width: 390px; }
        .hero-tag { display: inline-block; margin-top: 30px; padding: 10px 15px; border: 1px solid #563b70; color: #c1b2d2; font-size: 10px; letter-spacing: 2px; background: #563b7018; }

        .content {
            max-width: 1250px; margin: 65px auto; padding: 0 6%;
            display: grid; grid-template-columns: 1fr 310px; gap: 55px;
        }

        .section { margin-bottom: 55px; }
        .section-label { color: #9572b5; font-size: 11px; letter-spacing: 4px; margin-bottom: 12px; }
        .section h2 { font-size: 27px; margin-bottom: 22px; padding-bottom: 15px; border-bottom: 1px solid #392747; }
        .section p { color: #aaa9b1; font-size: 14px; line-height: 2; margin-bottom: 15px; }

        .info-card { background: #121016; border: 1px solid #563b70; padding: 25px; height: fit-content; }
        .info-card h3 { font-size: 16px; letter-spacing: 2px; margin-bottom: 22px; color: #c1b2d2; }
        .info-row { padding: 14px 0; border-bottom: 1px solid #302438; }
        .info-row small { display: block; color: #9572b5; font-size: 10px; letter-spacing: 2px; margin-bottom: 7px; }
        .info-row strong { font-size: 13px; font-weight: normal; color: #e0dce6; }

        .abilities { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .ability { background: #15121a; border: 1px solid #392747; padding: 22px; }
        .ability h3 { color: #b8a0d0; font-size: 15px; margin-bottom: 10px; }
        .ability p { margin: 0; font-size: 12px; line-height: 1.7; }

        .games { display: flex; flex-wrap: wrap; gap: 10px; }
        .game-tag { padding: 12px 17px; background: #15121a; border: 1px solid #392747; color: #c1b2d2; font-size: 12px; }

        footer { padding: 25px; text-align: center; color: #68625e; border-top: 1px solid #302438; font-size: 11px; }

        @media (max-width: 850px) {
            .content { grid-template-columns: 1fr; }
            .hero { min-height: 600px; }
            .hero-image { opacity: .45; width: 100%; }
        }

        @media (max-width: 600px) {
            header { height: auto; padding: 22px; flex-direction: column; gap: 20px; }
            nav { gap: 15px; flex-wrap: wrap; justify-content: center; }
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
        <small class="eyebrow">BIOGRAFIA DO ESPECTRO</small>
        <h1>{{ strtoupper($personagem->nome) }}</h1>
        <p class="hero-subtitle">A sombra do Netherrealm</p>

        <p class="hero-description">
            Uma entidade sombria que utiliza poderes das trevas
            e manipulação de sombras. Sua verdadeira identidade
            está ligada ao passado de um dos guerreiros mais conhecidos
            da franquia.
        </p>

        <div class="hero-tag">ESPECTRO · {{ strtoupper($personagem->reino) }}</div>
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
                Sua existência é marcada pela corrupção, pelo domínio
                das sombras e pelo afastamento de sua antiga identidade.
            </p>
        </section>

        <section class="section">
            <small class="section-label">02 · TRAJETÓRIA</small>
            <h2>História</h2>

            <p>
                Após sua morte, Bi-Han retorna como uma criatura
                das trevas e passa a agir sob o nome de Noob Saibot.
            </p>

            <p>
                Sua relação com o clã Lin Kuei e com seu irmão
                Kuai Liang é um dos elementos centrais de sua história.
            </p>

            <p>
                Em Mortal Kombat 11, Noob Saibot aparece como
                um dos combatentes envolvidos nos conflitos
                provocados pela chegada de Kronika.
            </p>
        </section>

        <section class="section">
            <small class="section-label">03 · COMBATE</small>
            <h2>Habilidades e poderes</h2>

            <div class="abilities">
                <div class="ability"><h3>Manipulação das sombras</h3><p>{{ $personagem->habilidades }}</p></div>
                <div class="ability"><h3>Clone sombrio</h3><p>Cria uma duplicata de sombra para auxiliar em seus ataques.</p></div>
                <div class="ability"><h3>Teletransporte</h3><p>Move-se por meio de técnicas ligadas às sombras.</p></div>
                <div class="ability"><h3>Energia do Netherrealm</h3><p>Utiliza poderes sobrenaturais associados ao reino dos mortos.</p></div>
            </div>
        </section>

        <section class="section">
            <small class="section-label">04 · FRANQUIA</small>
            <h2>Aparições</h2>

            <div class="games">
                <div class="game-tag">Mortal Kombat II</div>
                <div class="game-tag">Mortal Kombat 3</div>
                <div class="game-tag">Mortal Kombat: Deception</div>
                <div class="game-tag">Mortal Kombat: Armageddon</div>
                <div class="game-tag">Mortal Kombat (2011)</div>
                <div class="game-tag">Mortal Kombat X</div>
                <div class="game-tag">Mortal Kombat 11</div>
            </div>
        </section>

    </div>

    <aside class="info-card">
        <h3>INFORMAÇÕES</h3>
        <div class="info-row"><small>NOME</small><strong>{{ $personagem->nome_completo }}</strong></div>
        <div class="info-row"><small>IDENTIDADE</small><strong>{{ $personagem->nome }}</strong></div>
        <div class="info-row"><small>ANTIGA IDENTIDADE</small><strong>Sub-Zero</strong></div>
        <div class="info-row"><small>AFILIAÇÃO</small><strong>Irmandade das Sombras</strong></div>
        <div class="info-row"><small>REINO</small><strong>{{ $personagem->reino }}</strong></div>
        <div class="info-row"><small>AFINIDADE</small><strong>Sombras</strong></div>
        <div class="info-row"><small>FRANQUIA</small><strong>Mortal Kombat</strong></div>
    </aside>
</main>

<x-comentarios :item="$personagem" tipo="personagem" />


<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>
