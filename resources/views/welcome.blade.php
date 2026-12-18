<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mortal Kombat Wiki</title>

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
            font-family: Arial, sans-serif;
        }

        header {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            background: rgba(15, 15, 17, 0.97);
            border-bottom: 1px solid #342126;
            position: relative;
            z-index: 10;
            gap: 25px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            white-space: nowrap;
        }

        .logo span {
            color: #b8323b;
        }

        nav {
            display: flex;
            gap: 35px;
        }

        nav a {
            color: #c9c5c0;
            text-decoration: none;
            font-size: 13px;
            letter-spacing: 1.5px;
            transition: 0.3s;
        }

        nav a:hover,
        nav a.active {
            color: #e14b55;
        }

        /* ACESSO À CONTA */

        .auth-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .auth-nav a,
        .auth-nav button {
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            transition: .3s;
            cursor: pointer;
        }

        .auth-login {
            color: #ddd;
            padding: 11px 16px;
            border: 1px solid #514044;
            background: transparent;
        }

        .auth-login:hover {
            color: #fff;
            border-color: #b8323b;
        }

        .auth-register {
            color: white;
            background: #a52e39;
            border: 1px solid #c0444d;
            padding: 12px 17px;
        }

        .auth-register:hover {
            background: #c13b47;
            box-shadow: 0 0 20px rgba(193, 59, 71, .2);
        }

        .auth-nav form {
            margin: 0;
        }

        .hero {
            min-height: 660px;
            display: flex;
            align-items: center;
            padding: 90px 12%;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(90deg, #0b0b0d 8%, rgba(11,11,13,.88) 42%, rgba(11,11,13,.35) 100%),
                linear-gradient(0deg, #0b0b0d 0%, transparent 45%),
                url('/imagens/background-mk.jpg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(145, 30, 42, 0.08));
            pointer-events: none;
        }

        .hero-content {
            max-width: 680px;
            position: relative;
            z-index: 2;
        }

        .tag {
            color: #d64a52;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: clamp(43px, 6vw, 79px);
            line-height: 1.02;
            letter-spacing: -2px;
            margin-bottom: 28px;
            text-shadow: 0 4px 25px rgba(0,0,0,.6);
        }

        h1 span {
            color: #b8323b;
        }

        .description {
            color: #b1aaa5;
            font-size: 16px;
            line-height: 1.9;
            max-width: 570px;
            margin-bottom: 38px;
        }

        .main-button {
            display: inline-block;
            padding: 17px 32px;
            background: #a52e39;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            border: 1px solid #c0444d;
            transition: 0.3s;
        }

        .main-button:hover {
            background: #c13b47;
            box-shadow: 0 0 25px rgba(193, 59, 71, .3);
            transform: translateY(-3px);
        }

        .section {
            padding: 85px 8%;
            max-width: 1500px;
            margin: auto;
        }

        .section-heading {
            margin-bottom: 42px;
        }

        .section-tag {
            color: #b8323b;
            font-size: 11px;
            letter-spacing: 4px;
            font-weight: bold;
            margin-bottom: 13px;
        }

        .section-title {
            font-size: 32px;
            letter-spacing: 1px;
            margin-bottom: 13px;
        }

        .section-subtitle {
            color: #89827e;
            font-size: 14px;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .card {
            background: linear-gradient(145deg, #1b191b, #111113);
            border: 1px solid #30272a;
            padding: 35px 30px;
            min-height: 225px;
            position: relative;
            overflow: hidden;
            transition: .3s;
        }

        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 45px;
            height: 2px;
            background: #b8323b;
            transition: .3s;
        }

        .card:hover {
            border-color: #8f3039;
            transform: translateY(-7px);
            box-shadow: 0 12px 35px rgba(0,0,0,.3);
        }

        .card:hover::before {
            width: 100%;
        }

        .card-number {
            color: #633037;
            font-size: 12px;
            letter-spacing: 3px;
            margin-bottom: 25px;
            font-weight: bold;
        }

        .card h3 {
            font-size: 23px;
            margin-bottom: 16px;
        }

        .card p {
            color: #96908a;
            line-height: 1.8;
            font-size: 13px;
        }

        .card a {
            display: inline-block;
            margin-top: 25px;
            color: #d34b52;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
            font-weight: bold;
            transition: .3s;
        }

        .card a:hover {
            color: #ff737c;
            transform: translateX(4px);
        }

        .quote-section {
            padding: 65px 8%;
            text-align: center;
            background: #121113;
            border-top: 1px solid #292124;
            border-bottom: 1px solid #292124;
        }

        .quote-section p {
            color: #d6d0ca;
            font-size: clamp(19px, 3vw, 29px);
            font-weight: bold;
            letter-spacing: 2px;
        }

        .quote-section span {
            display: block;
            color: #a8323b;
            font-size: 11px;
            letter-spacing: 4px;
            margin-top: 18px;
        }

        footer {
            padding: 32px 8%;
            text-align: center;
            color: #68625e;
            font-size: 11px;
            letter-spacing: 1.5px;
        }

        @media (max-width: 1100px) {
            header {
                padding: 20px 5%;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav {
                gap: 22px;
            }
        }

        @media (max-width: 850px) {
            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .hero {
                background-position: 60% center;
            }
        }

        @media (max-width: 700px) {
            header {
                padding: 25px 6%;
                flex-direction: column;
                gap: 22px;
            }

            nav {
                gap: 18px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav a {
                font-size: 11px;
            }

            .auth-nav {
                justify-content: center;
                flex-wrap: wrap;
            }

            .hero {
                min-height: 570px;
                padding: 75px 8%;
                background-position: 65% center;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 65px 7%;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <x-wiki-header />

    <main>

        <section class="hero">
            <div class="hero-content">

                <p class="tag">O UNIVERSO DE MORTAL KOMBAT</p>

                <h1>
                    CONHEÇA A<br>
                    <span>HISTÓRIA</span> POR<br>
                    TRÁS DO COMBATE.
                </h1>

                <p class="description">
                    Explore personagens, descubra histórias,
                    conheça os reinos e mergulhe no universo
                    de Mortal Kombat através de uma enciclopédia
                    dedicada à franquia.
                </p>

                <a href="/personagens" class="main-button">
                    EXPLORAR PERSONAGENS →
                </a>

            </div>
        </section>

        <section class="section">

            <div class="section-heading">
                <p class="section-tag">DESCUBRA MAIS</p>

                <h2 class="section-title">Explore o universo</h2>

                <p class="section-subtitle">
                    Personagens, jogos e acontecimentos que construíram
                    uma das maiores franquias dos jogos de luta.
                </p>
            </div>

            <div class="cards">

                <div class="card">
                    <div class="card-number">01 / LUTADORES</div>

                    <h3>Personagens</h3>

                    <p>
                        Conheça a trajetória, habilidades,
                        golpes e finalizações de cada lutador.
                    </p>

                    <a href="/personagens">EXPLORAR PERSONAGENS →</a>
                </div>

                <div class="card">
                    <div class="card-number">02 / FRANQUIA</div>

                    <h3>Jogos</h3>

                    <p>
                        Explore os títulos da franquia e descubra
                        suas histórias e características.
                    </p>

                    <a href="/jogos">EXPLORAR JOGOS →</a>
                </div>

                <div class="card">
                    <div class="card-number">03 / CRONOLOGIA</div>

                    <h3>História</h3>

                    <p>
                        Descubra os acontecimentos, as cronologias
                        e os reinos que formam esse universo.
                    </p>

                    <a href="/historia">EXPLORAR HISTÓRIA →</a>
                </div>

            </div>

        </section>

        <section class="quote-section">
            <p>THE FIGHT FOR THE REALMS NEVER ENDS.</p>
            <span>MORTAL KOMBAT WIKI</span>
        </section>

    </main>

    <footer>
        MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
    </footer>

</body>
</html>
```