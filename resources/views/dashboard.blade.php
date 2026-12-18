
<x-layouts::app :title="'Minha conta'">

    <style>
        .mk-dashboard {
            min-height: 100vh;
            padding: 35px;
            background: #0b0b0b;
            color: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .mk-welcome {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 35px;
            border: 1px solid #292929;
            border-left: 4px solid #c51d2b;
            border-radius: 8px;
            background:
                radial-gradient(ellipse at right, rgba(150,0,0,.18), transparent 55%),
                #151515;
            margin-bottom: 30px;
        }

        .mk-avatar {
            width: 100px;
            height: 100px;
            flex-shrink: 0;
            border: 3px solid #b51220;
            border-radius: 50%;
            object-fit: cover;
            background: #242424;
        }

        .mk-avatar-placeholder {
            display: flex;
            width: 100px;
            height: 100px;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            border: 3px solid #b51220;
            border-radius: 50%;
            background: #242424;
            color: #e32636;
            font-size: 30px;
            font-weight: 900;
        }

        .mk-welcome span {
            color: #e32636;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .mk-welcome h1 {
            margin: 12px 0;
            color: #fff;
            font-size: 32px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .mk-welcome p {
            color: #999;
            font-size: 14px;
        }

        .mk-section-title {
            margin-bottom: 17px;
            color: #fff;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .mk-section-title::after {
            content: "";
            display: block;
            width: 45px;
            height: 3px;
            margin-top: 9px;
            background: #c51d2b;
        }

        .mk-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .mk-card {
            display: block;
            padding: 24px;
            border: 1px solid #292929;
            border-radius: 8px;
            background: #151515;
            text-decoration: none;
            transition: .2s;
        }

        .mk-card:hover {
            border-color: #b51220;
            transform: translateY(-3px);
            background: #1b1112;
        }

        .mk-card-icon {
            display: flex;
            width: 43px;
            height: 43px;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
            border-radius: 7px;
            background: rgba(181,18,32,.15);
            color: #e32636;
            font-size: 21px;
        }

        .mk-card h3 {
            margin-bottom: 7px;
            color: #fff;
            font-size: 16px;
            font-weight: 800;
        }

        .mk-card p {
            color: #888;
            font-size: 13px;
            line-height: 1.6;
        }

        .mk-account {
            padding: 23px;
            border: 1px solid #292929;
            border-radius: 8px;
            background: #151515;
        }

        .mk-account p {
            margin-bottom: 8px;
            color: #999;
            font-size: 13px;
        }

        .mk-account strong {
            color: #eee;
        }

        .mk-back {
            display: inline-block;
            margin-top: 25px;
            color: #e32636;
            font-size: 13px;
            text-decoration: none;
        }

        .mk-back:hover {
            color: #ff5967;
        }

        @media (max-width: 650px) {
            .mk-dashboard {
                padding: 20px 14px;
            }

            .mk-welcome {
                align-items: flex-start;
                flex-direction: column;
                padding: 25px 20px;
            }

            .mk-welcome h1 {
                font-size: 25px;
            }

            .mk-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <main class="mk-dashboard">

        <section class="mk-welcome">

            @if (auth()->user()->avatar)
                <img
                    src="{{ asset('storage/' . auth()->user()->avatar) }}"
                    alt="Foto de perfil"
                    class="mk-avatar">
            @else
                <div class="mk-avatar-placeholder">
                    {{ auth()->user()->initials() }}
                </div>
            @endif

            <div>
                <span>ÁREA DO USUÁRIO</span>

                <h1>
                    Bem-vindo, {{ auth()->user()->name }}!
                </h1>

                <p>
                    Sua jornada pelo universo de Mortal Kombat começa aqui.
                    Gerencie sua conta e participe da comunidade.
                </p>
            </div>

        </section>

        <h2 class="mk-section-title">Minha comunidade</h2>

        <section class="mk-grid">

            <a href="{{ route('profile.edit') }}" class="mk-card">
                <div class="mk-card-icon">♟</div>
                <h3>Meu perfil</h3>
                <p>Visualize e gerencie as informações da sua conta.</p>
            </a>

            <a href="{{ route('favorites.index') }}" class="mk-card">
                <div class="mk-card-icon">♥</div>
                <h3>Meus favoritos</h3>
                <p>Reúna seus personagens e jogos favoritos.</p>
            </a>

            <a href="{{ route('comentarios.index') }}" class="mk-card">
                <div class="mk-card-icon">✉</div>
                <h3>Meus comentários</h3>
                <p>Acompanhe suas participações nas páginas da Wiki.</p>
            </a>

            <a href="{{ route('contribuicoes.index') }}" class="mk-card">
                <div class="mk-card-icon">✎</div>
                <h3>Minhas contribuições</h3>
                <p>Acompanhe suas sugestões e edições enviadas.</p>
            </a>

        </section>

        <h2 class="mk-section-title">Informações da conta</h2>

        <section class="mk-account">

            <p>Nome de usuário</p>
            <p><strong>{{ auth()->user()->name }}</strong></p>

            <p style="margin-top: 18px;">E-mail cadastrado</p>
            <p><strong>{{ auth()->user()->email }}</strong></p>

            <p style="margin-top: 18px;">Tipo de conta</p>
            <p>
                <strong>
                    {{ auth()->user()->isAdmin() ? 'Administrador' : 'Membro' }}
                </strong>
            </p>

        </section>

        <a href="{{ route('home') }}" class="mk-back">
            ← Voltar para a Mortal Kombat Wiki
        </a>

    </main>

</x-layouts::app>
