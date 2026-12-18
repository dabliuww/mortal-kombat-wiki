
<!DOCTYPE html>
<html lang="pt-BR" class="dark">

<head>
    @include('partials.head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Minha conta' }} | Mortal Kombat Wiki</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #0b0b0b !important;
            color: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* MENU LATERAL */

        .mk-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            padding: 25px 18px;
            background: #111 !important;
            border-right: 1px solid #292929;
            z-index: 50;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* IDENTIDADE DA WIKI */

        .mk-brand {
            display: block;
            padding: 10px 8px 25px;
            border-bottom: 1px solid #292929;
            text-decoration: none;
        }

        .mk-brand h2 {
            margin: 0;
            color: #fff;
            font-size: 19px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .mk-brand h2 span {
            color: #e32636;
        }

        .mk-brand p {
            margin-top: 6px;
            color: #777;
            font-size: 9px;
            letter-spacing: 3px;
        }

        /* USUÁRIO */

        .mk-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 5px;
            border-bottom: 1px solid #292929;
        }

        .mk-user img,
        .mk-user-placeholder {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border: 2px solid #b51220;
            border-radius: 50%;
            object-fit: cover;
        }

        .mk-user-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #242424;
            color: #e32636;
            font-weight: 900;
        }

        .mk-user-info {
            min-width: 0;
        }

        .mk-user-info strong {
            display: block;
            overflow: hidden;
            color: #fff;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .mk-user-info span {
            display: block;
            margin-top: 5px;
            color: #888;
            font-size: 11px;
        }

        /* TÍTULOS DO MENU */

        .mk-nav-title {
            margin: 25px 10px 12px;
            color: #666;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        /* LINKS */

        .mk-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .mk-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            border: 1px solid transparent;
            border-radius: 5px;
            color: #aaa;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .mk-nav a:hover,
        .mk-nav a.active {
            background: rgba(181, 18, 32, .12);
            border-color: rgba(181, 18, 32, .25);
            color: #fff;
        }

        .mk-nav a.active {
            border-left: 3px solid #e32636;
        }

        .mk-nav-icon {
            width: 20px;
            color: #e32636;
            font-size: 17px;
            text-align: center;
        }

        /* SAIR DA CONTA */

        .mk-sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #292929;
        }

        .mk-logout {
            width: 100%;
            padding: 13px;
            background: #211012;
            border: 1px solid #512027;
            border-radius: 5px;
            color: #ff6975;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .mk-logout:hover {
            background: #b51220;
            color: #fff;
        }

        /* CONTEÚDO */

        .mk-main {
            min-height: 100vh;
            margin-left: 260px;
            background: #0b0b0b;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 900px) {
            .mk-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .mk-main {
                margin-left: 0;
            }

            .mk-sidebar-bottom {
                margin-top: 25px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <aside class="mk-sidebar">

        <!-- LOGO -->

        <a href="{{ route('home') }}" class="mk-brand">
            <h2>MORTAL KOMBAT <span>WIKI</span></h2>
            <p>ÁREA DO USUÁRIO</p>
        </a>

        <!-- INFORMAÇÕES DO USUÁRIO -->

        <div class="mk-user">

            @if (auth()->user()->avatar)
                <img
                    src="{{ asset('storage/' . auth()->user()->avatar) }}"
                    alt="Foto de perfil">
            @else
                <div class="mk-user-placeholder">
                    {{ auth()->user()->initials() }}
                </div>
            @endif

            <div class="mk-user-info">
                <strong>{{ auth()->user()->name }}</strong>

                <span>
                    {{ auth()->user()->isAdmin() ? 'Administrador' : 'Membro' }}
                </span>
            </div>

        </div>

        <!-- MINHA CONTA -->

        <div class="mk-nav-title">MINHA CONTA</div>

        <nav class="mk-nav">

            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <span class="mk-nav-icon">⌂</span>
                Painel principal

            </a>

        </nav>

        <!-- WIKI -->

        <div class="mk-nav-title">MORTAL KOMBAT WIKI</div>

        <nav class="mk-nav">

            <a href="{{ route('home') }}">
                <span class="mk-nav-icon">⌂</span>
                Página inicial
            </a>

           
        </nav>

        <!-- SAIR -->

        <div class="mk-sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="mk-logout">
                    ↪ SAIR DA CONTA
                </button>
            </form>

        </div>

    </aside>

    <!-- CONTEÚDO DA PÁGINA -->

    <main class="mk-main">
        {{ $slot }}
    </main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

</body>
</html>
