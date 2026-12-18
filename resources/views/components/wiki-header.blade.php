<style>
    header.mk-header {
        box-sizing: border-box;
        width: 100%;
        height: auto;
        min-height: 82px;
        padding: 18px 4%;
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        background: #111113;
        border-bottom: 1px solid #342126;
        position: relative;
        z-index: 100;
        font-family: Arial, sans-serif;
    }

    .mk-header .mk-logo {
        color: #f1eee9;
        text-decoration: none;
        font-size: 21px;
        font-weight: bold;
        letter-spacing: 1.5px;
        white-space: nowrap;
    }

    .mk-header .mk-logo span {
        color: #b8323b;
    }

    .mk-header .mk-nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: clamp(14px, 1.7vw, 30px);
    }

    .mk-header .mk-nav a {
        color: #c9c5c0;
        font-size: 12px;
        font-weight: normal;
        letter-spacing: 1px;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .mk-header .mk-nav a:hover,
    .mk-header .mk-nav a.active {
        color: #e14b55;
    }

    .mk-header .mk-tools {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .mk-header .mk-account {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mk-header .mk-account form {
        margin: 0;
    }

    .mk-header .mk-account-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 14px;
        min-height: 38px;
        background: transparent;
        border: 1px solid #49383c;
        color: #f1eee9;
        text-decoration: none;
        font-family: inherit;
        font-size: 10px;
        font-weight: bold;
        letter-spacing: .8px;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s;
    }

    .mk-header .mk-account-link:hover {
        border-color: #e14b55;
        color: #e14b55;
    }

    .mk-header .mk-admin-link {
        color: #e14b55;
        border-color: #823039;
    }

    .mk-header .mk-logout {
        background: #a52e39;
        border-color: #c0444d;
        color: white;
    }

    .mk-header .mk-search {
        width: 215px;
    }

    .mk-admin-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 22px 0;
    }

    .mk-admin-action {
        display: inline-flex;
        align-items: center;
        padding: 13px 18px;
        background: #191517;
        border: 1px solid #823039;
        color: #e14b55;
        text-decoration: none;
        font-family: Arial, sans-serif;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: 1px;
        transition: .2s;
    }

    .mk-admin-action:hover {
        background: #a52e39;
        color: white;
    }

    .mk-success {
        width: 88%;
        max-width: 1300px;
        margin: 20px auto;
        padding: 16px;
        background: #18251c;
        border: 1px solid #36553d;
        color: #b9dfc1;
        font-size: 14px;
    }

    @media (max-width: 1250px) {
        header.mk-header {
            justify-content: center;
        }

        .mk-header .mk-tools {
            justify-content: center;
            flex-wrap: wrap;
        }
    }

    @media (max-width: 700px) {
        header.mk-header {
            flex-direction: column;
            padding: 22px 5%;
            gap: 20px;
        }

        .mk-header .mk-tools {
            width: 100%;
        }

        .mk-header .mk-search {
            width: 100%;
        }

        .mk-header .mk-account {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>

<header class="mk-header">

    <a href="{{ route('home') }}" class="mk-logo">
        MORTAL KOMBAT <span>WIKI</span>
    </a>

    <nav class="mk-nav">

        <a href="{{ route('home') }}"
           class="{{ request()->is('/') ? 'active' : '' }}">
            INÍCIO
        </a>

        <a href="{{ url('/personagens') }}"
           class="{{ request()->is('personagens', 'personagens/*') ? 'active' : '' }}">
            PERSONAGENS
        </a>

        <a href="{{ url('/jogos') }}"
           class="{{ request()->is('jogos') ? 'active' : '' }}">
            JOGOS
        </a>

        <a href="{{ url('/historia') }}"
           class="{{ request()->is('historia') ? 'active' : '' }}">
            HISTÓRIA
        </a>

    </nav>

    <div class="mk-tools">

        <x-pesquisa-global />

        <div class="mk-account">

            @auth

                <a href="{{ route('dashboard') }}"
                   class="mk-account-link">
                    MINHA CONTA
                </a>

                @if (auth()->user()->isAdmin())

                    <a href="{{ route('admin.index') }}"
                       class="mk-account-link mk-admin-link">
                        ADMIN
                    </a>

                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="mk-account-link mk-logout">
                        SAIR
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}"
                   class="mk-account-link">
                    ENTRAR
                </a>

                @if (\Illuminate\Support\Facades\Route::has('register'))

                    <a href="{{ route('register') }}"
                       class="mk-account-link mk-logout">
                        CADASTRAR
                    </a>

                @endif

            @endauth

        </div>

    </div>

</header>

@if (session('success'))
    <div class="mk-success" role="status">
        {{ session('success') }}
    </div>
@endif