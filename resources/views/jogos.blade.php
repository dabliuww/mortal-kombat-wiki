
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jogos | Mortal Kombat Wiki</title>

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

/* CABEÇALHO */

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
}

.logo {
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 2px;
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

/* APRESENTAÇÃO */

.hero {
    padding: 85px 8% 75px;
    background:
        radial-gradient(ellipse at 85% 45%, rgba(184, 50, 59, 0.13), transparent 45%),
        linear-gradient(135deg, #171214, #0b0b0d 65%);
    border-bottom: 1px solid #302126;
    position: relative;
    overflow: hidden;
}

.hero::after {
    content: "MK";
    position: absolute;
    right: 9%;
    top: 50%;
    transform: translateY(-50%);
    font-size: clamp(150px, 22vw, 300px);
    font-weight: bold;
    color: rgba(184, 50, 59, 0.045);
    pointer-events: none;
}

.hero-content {
    max-width: 720px;
    position: relative;
    z-index: 2;
}

.eyebrow {
    color: #d64a52;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 5px;
    margin-bottom: 22px;
}

.hero h1 {
    font-size: clamp(48px, 7vw, 82px);
    letter-spacing: -2px;
    line-height: 1;
    margin-bottom: 25px;
}

.hero h1 span {
    color: #b8323b;
}

.hero p {
    color: #aaa39e;
    font-size: 15px;
    line-height: 1.9;
    max-width: 590px;
}

.hero-line {
    width: 75px;
    height: 3px;
    background: #b8323b;
    margin-top: 32px;
}

/* CATÁLOGO */

.container {
    max-width: 1500px;
    margin: auto;
    padding: 75px 8% 95px;
}

.section-header {
    margin-bottom: 38px;
}

.section-label {
    color: #b8323b;
    font-size: 11px;
    letter-spacing: 4px;
    font-weight: bold;
    margin-bottom: 13px;
}

.section-header h2 {
    font-size: 30px;
    letter-spacing: 1px;
    margin-bottom: 12px;
}

.section-description {
    color: #89827e;
    font-size: 14px;
    line-height: 1.7;
}

/* CARDS */

.games-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.game-card {
    background: linear-gradient(145deg, #1b191b, #111113);
    border: 1px solid #30272a;
    overflow: hidden;
    position: relative;
    transition: .3s;
}

.game-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 45px;
    height: 2px;
    background: #b8323b;
    transition: .3s;
    z-index: 2;
}

.game-card:hover {
    border-color: #8f3039;
    transform: translateY(-7px);
    box-shadow: 0 12px 35px rgba(0,0,0,.3);
}

.game-card:hover::before {
    width: 100%;
}

.game-image-area {
    height: 320px;
    padding: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(ellipse at center, #292024, #111113 75%);
    border-bottom: 1px solid #30272a;
}

.game-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: .35s;
}

.game-card:hover .game-image {
    transform: scale(1.035);
}

.game-info {
    padding: 25px 27px 30px;
}

.game-year {
    color: #b8323b;
    font-size: 11px;
    letter-spacing: 3px;
    font-weight: bold;
}

.game-info h3 {
    font-size: 21px;
    margin: 13px 0;
}

.game-info p {
    color: #96908a;
    line-height: 1.8;
    font-size: 13px;
}

/* FAVORITOS */

.favorite-form {
    margin-top: 22px;
}

.favorite-button {
    width: 100%;
    padding: 13px 15px;
    background: transparent;
    color: #e14b55;
    border: 1px solid #a8323b;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
    cursor: pointer;
    transition: .3s;
}

.favorite-button:hover {
    background: rgba(168, 50, 59, .16);
    border-color: #e14b55;
    box-shadow: 0 0 18px rgba(190, 48, 59, .15);
}

.favorite-login {
    display: block;
    margin-top: 22px;
    padding: 13px 15px;
    text-align: center;
    background: transparent;
    color: #aaa29d;
    border: 1px solid #494044;
    text-decoration: none;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
    transition: .3s;
}

.favorite-login:hover {
    color: white;
    border-color: #a8323b;
}

/* RODAPÉ */

footer {
    padding: 32px 8%;
    text-align: center;
    color: #68625e;
    font-size: 11px;
    letter-spacing: 1.5px;
    border-top: 1px solid #292124;
}

/* RESPONSIVIDADE */

@media (max-width: 1000px) {
    .games-grid {
        grid-template-columns: repeat(2, 1fr);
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

    .hero {
        padding: 70px 7%;
    }

    .hero::after {
        right: -5%;
    }

    .container {
        padding: 60px 7%;
    }

    .games-grid {
        grid-template-columns: 1fr;
    }

    .game-image-area {
        height: 350px;
    }
}
</style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

@php
    $favoritosIds = auth()->check()
        ? auth()->user()
            ->favorites()
            ->where('favoritable_type', \App\Models\Jogo::class)
            ->pluck('favoritable_id')
            ->all()
        : [];
@endphp

<x-wiki-header />

<main>

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">ENCICLOPÉDIA DA FRANQUIA</p>

        <h1>OS JOGOS DE<br><span>MORTAL KOMBAT</span></h1>

        <p>
            Explore a trajetória de Mortal Kombat através de seus jogos.
            Conheça os principais capítulos da franquia, desde os primeiros
            torneios até os confrontos mais recentes.
        </p>

        <div class="hero-line"></div>
    </div>
</section>

<section class="container">

    <div class="section-header">
        <p class="section-label">01 · COLEÇÃO</p>
        <h2>Jogos da franquia</h2>
        <p class="section-description">
            Uma seleção dos principais títulos que marcaram a história da série.
        </p>
    </div>

    <div class="games-grid">

        @foreach($jogos as $jogo)

        @php
            $ehFavorito = in_array($jogo->id, $favoritosIds);
        @endphp

        <article class="game-card" id="jogo-{{ $jogo->id }}">

            <div class="game-image-area">
                <img class="game-image"
                     src="{{ $jogo->imagem }}"
                     alt="Capa de {{ $jogo->nome }}"
                     loading="lazy"
                     decoding="async"
                     referrerpolicy="no-referrer">
            </div>

            <div class="game-info">

                <small class="game-year">{{ $jogo->ano }}</small>

                <h3>{{ $jogo->nome }}</h3>

                <p>{{ $jogo->descricao }}</p>

                @auth
                    <form
                        action="{{ route(
                            $ehFavorito ? 'favorites.destroy' : 'favorites.store',
                            ['type' => 'jogo', 'id' => $jogo->id]
                        ) }}"
                        method="POST"
                        class="favorite-form">

                        @csrf

                        @if($ehFavorito)
                            @method('DELETE')
                        @endif

                        <button type="submit" class="favorite-button">
                            {{ $ehFavorito ? '♥ REMOVER DOS FAVORITOS' : '♡ ADICIONAR AOS FAVORITOS' }}
                        </button>

                    </form>
                @else
                    <a href="{{ route('login') }}" class="favorite-login">
                        ENTRE PARA FAVORITAR
                    </a>
                @endauth

            </div>

        </article>

        @endforeach

    </div>

</section>

</main>

<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

</body>
</html>
