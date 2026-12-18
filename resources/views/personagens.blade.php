
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personagens | Mortal Kombat Wiki</title>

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
            min-height: 100vh;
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

        /* CONTEÚDO */

        .container {
            width: 84%;
            max-width: 1450px;
            margin: 65px auto;
        }

        .heading {
            margin-bottom: 38px;
        }

        .heading span {
            color: #d64a52;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .heading h2 {
            font-size: clamp(32px, 4vw, 46px);
            letter-spacing: -1px;
            text-transform: uppercase;
            margin-top: 13px;
        }

        .heading p {
            color: #99918d;
            font-size: 14px;
            line-height: 1.8;
            margin-top: 13px;
        }

        /* SELEÇÃO DE PERSONAGENS */

        .selection {
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .roster {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            align-content: start;
            padding: 18px;
            background: linear-gradient(145deg, #181719, #101012);
            border: 1px solid #30272a;
        }

        .fighter {
            position: relative;
            background: #171517;
            border: 2px solid #30272a;
            cursor: pointer;
            overflow: hidden;
            transition: .25s;
            aspect-ratio: 1 / 1;
            padding: 0;
        }

        .fighter::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(0,0,0,.35), transparent 55%);
            pointer-events: none;
        }

        .fighter:hover {
            border-color: #a8323b;
            transform: translateY(-3px);
        }

        .fighter.active {
            border-color: #d64a52;
            box-shadow: 0 0 18px rgba(190, 48, 59, .25);
        }

        .fighter img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: .3s;
        }

        .fighter:hover img {
            transform: scale(1.06);
        }

        /* DESTAQUE DO PERSONAGEM */

        .showcase {
            background:
                radial-gradient(ellipse at 50% 30%, rgba(135, 35, 44, .12), transparent 65%),
                linear-gradient(145deg, #1b191b, #0b0b0d);
            border: 1px solid #38272b;
            min-height: 590px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .showcase::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 65px;
            height: 2px;
            background: #b8323b;
            z-index: 3;
        }

        .showcase-image {
            position: absolute;
            inset: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: .88;
        }

        .showcase-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            filter: drop-shadow(0 0 28px rgba(0,0,0,.8));
        }

        .showcase-info {
            position: relative;
            z-index: 2;
            padding: 38px;
            background: linear-gradient(
                transparent,
                rgba(8,8,10,.92) 35%,
                #08080a 100%
            );
        }

        .showcase-info > span {
            color: #d64a52;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .showcase-info h2 {
            font-size: clamp(32px, 4vw, 45px);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 10px 0;
        }

        .showcase-info h3 {
            color: #aaa29d;
            font-size: 15px;
            font-weight: normal;
            margin-bottom: 17px;
        }

        .showcase-info p {
            color: #c0b9b4;
            line-height: 1.8;
            max-width: 520px;
            font-size: 14px;
        }

        .details {
            display: flex;
            gap: 35px;
            margin-top: 25px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid #39272b;
        }

        .detail strong {
            display: block;
            color: #a8323b;
            font-size: 10px;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .detail span {
            color: #eee8e3;
            font-size: 13px;
            letter-spacing: .3px;
        }

        /* BOTÕES */

        .profile-button {
            display: inline-block;
            margin-top: 28px;
            padding: 15px 24px;
            background: #a52e39;
            color: white;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1.8px;
            font-weight: bold;
            border: 1px solid #c0444d;
            transition: .3s;
        }

        .profile-button:hover {
            background: #c13b47;
            box-shadow: 0 0 22px rgba(193, 59, 71, .2);
            transform: translateY(-2px);
        }

        .profile-button.disabled {
            background: #292629;
            color: #777;
            border-color: #393439;
            pointer-events: none;
        }

        .favorite-form {
            display: inline-block;
            margin-left: 10px;
        }

        .favorite-button {
            display: inline-block;
            margin-top: 28px;
            padding: 15px 24px;
            background: transparent;
            color: #e14b55;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: bold;
            border: 1px solid #a8323b;
            cursor: pointer;
            transition: .3s;
        }

        .favorite-button:hover {
            background: rgba(168, 50, 59, .16);
            border-color: #e14b55;
            box-shadow: 0 0 18px rgba(190, 48, 59, .15);
        }

        .favorite-login {
            display: inline-block;
            margin-top: 28px;
            margin-left: 10px;
            padding: 15px 24px;
            background: transparent;
            color: #aaa29d;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: bold;
            border: 1px solid #494044;
            transition: .3s;
        }

        .favorite-login:hover {
            color: white;
            border-color: #a8323b;
        }

        .empty-message {
            color: #999;
            padding: 25px;
            background: #171517;
            border: 1px solid #30272a;
            grid-column: 1 / -1;
            line-height: 1.7;
        }

        /* RODAPÉ */

        footer {
            padding: 32px 8%;
            margin-top: 80px;
            text-align: center;
            color: #68625e;
            font-size: 11px;
            letter-spacing: 1.5px;
            border-top: 1px solid #292124;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 1100px) {
            .container {
                width: 90%;
            }
        }

        @media (max-width: 1000px) {
            .selection {
                grid-template-columns: 1fr;
            }

            .showcase {
                min-height: 540px;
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

            .container {
                width: 92%;
                margin: 45px auto;
            }

            .roster {
                grid-template-columns: repeat(3, 1fr);
                padding: 12px;
                gap: 9px;
            }

            .heading h2 {
                font-size: 30px;
            }

            .showcase {
                min-height: 520px;
            }

            .showcase-info {
                padding: 25px;
            }

            .showcase-info h2 {
                font-size: 32px;
            }

            .details {
                gap: 22px;
            }

            .favorite-form {
                margin-left: 0;
            }

            .favorite-login {
                margin-left: 0;
            }
        }
    
        /* APRESENTACAO RESUMIDA */

        #characterTitle {
            color: #d64a52;
            font-size: 17px;
            line-height: 1.5;
            margin-bottom: 8px;
            font-weight: normal;
        }

        #characterTitle:empty {
            display: none;
        }

        #characterFullName {
            color: #aaa29d;
            font-size: 13px;
            margin-bottom: 18px;
        }

        #characterDescription {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            overflow: hidden;
            overflow-wrap: anywhere;
            font-size: 14px;
            line-height: 1.8;
            max-height: 7.2em;
        }

    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

@php
    $personagemInicial = $personagens->first();

    $perfilInicial = '';

    if ($personagemInicial) {
        $slugInicial = $personagemInicial->nome === 'Kung Lao'
            ? 'kunglao'
            : \Illuminate\Support\Str::slug($personagemInicial->nome);

        $perfilInicial = $personagemInicial->perfilUrl();
    }

    $favoritosIds = auth()->check()
        ? auth()->user()
            ->favorites()
            ->where('favoritable_type', \App\Models\Personagem::class)
            ->pluck('favoritable_id')
            ->all()
        : [];

    $favoritoInicial = $personagemInicial
        ? in_array($personagemInicial->id, $favoritosIds)
        : false;
@endphp

<x-wiki-header />

<main class="container">

    <div class="heading">
        <span>O universo de Mortal Kombat</span>
        <h2>Seleção de personagens</h2>
        <p>Escolha um lutador e descubra sua história, origem e afiliação.</p>
    </div>

    @if (auth()->user()?->isAdmin())

    <div class="mk-admin-actions" id="mkCharacterAdmin">

        <a href="{{ route('admin.conteudo.create', [
            'tipo' => 'personagens',
            'retorno' => 'catalogo'
        ]) }}" class="mk-admin-action">
            + ADICIONAR PERSONAGEM
        </a>

        <a href="{{ route('admin.conteudo.index', 'personagens') }}"
           class="mk-admin-action">
            GERENCIAR PERSONAGENS
        </a>

    </div>

@endif

<section class="selection">

        <div class="roster" id="roster">

            @forelse ($personagens as $index => $personagem)

                @php
                    $slug = $personagem->nome === 'Kung Lao'
                        ? 'kunglao'
                        : \Illuminate\Support\Str::slug($personagem->nome);

                    $perfil = $personagem->perfilUrl();

                    $imagem = $personagem->imagemUrl() ?? '';

                    $icone = $personagem->iconeUrl();

                    $ehFavorito = in_array($personagem->id, $favoritosIds);
                @endphp

                <button
                    type="button"
                    class="fighter {{ $index === 0 ? 'active' : '' }}"
                    data-id="{{ $personagem->id }}"
                    data-favorite="{{ $ehFavorito ? 'true' : 'false' }}"
                    data-name="{{ $personagem->nome }}"
                    data-fullname="{{ $personagem->nome_completo ?? $personagem->nome }}"
                    data-title="{{ $personagem->titulo ?? '' }}"
                    data-realm="{{ $personagem->reino ?? 'Não informado' }}"
                    data-affiliation="{{ $personagem->afiliacao ?? 'Não informada' }}"
                    data-origin="{{ $personagem->origem ?? 'Não informada' }}"
                    data-description="{{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($personagem->biografia ?: $personagem->historia ?: 'Biografia ainda não cadastrada.'), 250) }}"
                    data-image="{{ $imagem }}"
                    data-profile="{{ $perfil }}">

                    <img
                        src="{{ $icone ?: '/imagens/personagens/placeholder.png' }}"
                        alt="{{ $personagem->nome }}"
                        onerror="this.src='/imagens/personagens/placeholder.png'">

                </button>

            @empty

                <p class="empty-message">
                    Nenhum personagem cadastrado no banco de dados.
                </p>

            @endforelse

        </div>

        <div class="showcase">

            <div class="showcase-image">
                <img
                    id="characterImage"
                    src="{{ $personagemInicial?->imagemUrl() ?? '' }}"
                    alt="{{ $personagemInicial?->nome ?? 'Personagem selecionado' }}">
            </div>

            <div class="showcase-info">

                <span id="characterOrigin">
                    {{ $personagemInicial?->origem ?? 'Origem não informada' }}
                </span>

                <h2 id="characterName">
                    {{ $personagemInicial?->nome ?? 'Nenhum personagem' }}
                </h2>

                <div id="characterTitle">{{ $personagemInicial?->titulo ?? '' }}</div>

                <h3 id="characterFullName">
                    {{ $personagemInicial?->nome_completo ?? '' }}
                </h3>

                <p id="characterDescription">
                    {{ \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish($personagemInicial?->biografia ?: $personagemInicial?->historia ?: 'Cadastre personagens no banco de dados.'), 250) }}
                </p>

                <div class="details">

                    <div class="detail">
                        <strong>REINO</strong>
                        <span id="characterRealm">
                            {{ $personagemInicial?->reino ?? 'Não informado' }}
                        </span>
                    </div>

                    <div class="detail">
                        <strong>AFILIAÇÃO</strong>
                        <span id="characterAffiliation">
                            {{ $personagemInicial?->afiliacao ?? 'Não informada' }}
                        </span>
                    </div>

                </div>

                <a
                    href="{{ $perfilInicial ?: '#' }}"
                    class="profile-button {{ $personagemInicial ? '' : 'disabled' }}"
                    id="profileButton">

                    {{ $personagemInicial ? 'VER PERFIL COMPLETO' : 'NENHUM PERFIL DISPONÍVEL' }}

                </a>

@if (auth()->user()?->isAdmin() && $personagemInicial)

    <a href="{{ route('admin.conteudo.edit', [
        'tipo' => 'personagens',
        'id' => $personagemInicial->id,
        'retorno' => 'catalogo'
    ]) }}"
       id="mkEditCharacter"
       data-template="{{ route('admin.conteudo.edit', [
           'tipo' => 'personagens',
           'id' => 999999999,
           'retorno' => 'catalogo'
       ]) }}"
       class="mk-admin-action"
       style="margin-top:12px;">
        EDITAR PERSONAGEM
    </a>

@endif

                @auth
                    @if ($personagemInicial)
                        <form
                            action="{{ route('favorites.store', ['type' => 'personagem', 'id' => $personagemInicial->id]) }}"
                            method="POST"
                            class="favorite-form"
                            id="favoriteForm">

                            @csrf

                            @if ($favoritoInicial)
                                @method('DELETE')
                            @endif

                            <button type="submit" class="favorite-button" id="favoriteButton">
                                {{ $favoritoInicial ? '♥ REMOVER DOS FAVORITOS' : '♡ ADICIONAR AOS FAVORITOS' }}
                            </button>

                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="favorite-login">
                        ENTRE PARA FAVORITAR
                    </a>
                @endauth

            </div>

        </div>

    </section>

</main>

<footer>
    MORTAL KOMBAT WIKI · ENCICLOPÉDIA NÃO OFICIAL
</footer>

<script>
    const fighters = document.querySelectorAll('.fighter');

    const characterName = document.getElementById('characterName');
    const characterFullName = document.getElementById('characterFullName');
    const characterTitle = document.getElementById('characterTitle');
    const characterOrigin = document.getElementById('characterOrigin');
    const characterDescription = document.getElementById('characterDescription');
    const characterRealm = document.getElementById('characterRealm');
    const characterAffiliation = document.getElementById('characterAffiliation');
    const characterImage = document.getElementById('characterImage');
    const profileButton = document.getElementById('profileButton');

    const favoriteForm = document.getElementById('favoriteForm');
    const favoriteButton = document.getElementById('favoriteButton');

    fighters.forEach(fighter => {

        fighter.addEventListener('click', () => {

            fighters.forEach(item => {
                item.classList.remove('active');
            });

            fighter.classList.add('active');

            const mkEdit = document.getElementById('mkEditCharacter');

            if (mkEdit) {
                mkEdit.href = mkEdit.dataset.template.replace(
                    '/999999999/editar',
                    '/' + fighter.dataset.id + '/editar'
                );
            }

            characterName.textContent = fighter.dataset.name;
            characterFullName.textContent = fighter.dataset.fullname;
            characterTitle.textContent = fighter.dataset.title || '';
            characterOrigin.textContent = fighter.dataset.origin;
            characterDescription.textContent = fighter.dataset.description;
            characterRealm.textContent = fighter.dataset.realm;
            characterAffiliation.textContent = fighter.dataset.affiliation;

            characterImage.src = fighter.dataset.image;
            characterImage.alt = fighter.dataset.name;

            if (fighter.dataset.profile) {
                profileButton.href = fighter.dataset.profile;
                profileButton.textContent = 'VER PERFIL COMPLETO';
                profileButton.classList.remove('disabled');
            } else {
                profileButton.href = '#';
                profileButton.textContent = 'PERFIL EM BREVE';
                profileButton.classList.add('disabled');
            }

            if (favoriteForm && favoriteButton) {

                const id = fighter.dataset.id;
                const isFavorite = fighter.dataset.favorite === 'true';

                favoriteForm.action = `/favoritos/personagem/${id}`;

                const methodInput = favoriteForm.querySelector('input[name="_method"]');

                if (isFavorite) {

                    if (!methodInput) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = '_method';
                        input.value = 'DELETE';
                        favoriteForm.appendChild(input);
                    } else {
                        methodInput.value = 'DELETE';
                    }

                    favoriteButton.textContent = '♥ REMOVER DOS FAVORITOS';

                } else {

                    if (methodInput) {
                        methodInput.remove();
                    }

                    favoriteButton.textContent = '♡ ADICIONAR AOS FAVORITOS';
                }
            }

        });

    });

    const mkSelectedCharacter = new URLSearchParams(
        window.location.search
    ).get('selecionado');

    if (mkSelectedCharacter) {
        const selecionado = Array.from(fighters).find(
            fighter => fighter.dataset.id === mkSelectedCharacter
        );

        if (selecionado) {
            selecionado.click();
        }
    }

</script>

</body>
</html>
