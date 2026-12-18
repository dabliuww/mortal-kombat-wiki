
<x-layouts::auth :title="'Criar conta'">

    <style>
        .register-title {
            color: #fff;
            font-size: 25px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 7px;
        }

        .register-description {
            color: #999;
            font-size: 13px;
            text-align: center;
            margin-bottom: 28px;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 17px;
        }

        .register-field label {
            display: block;
            color: #ddd;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .register-field input {
            width: 100%;
            padding: 13px 14px;
            background: #0c0c0c;
            border: 1px solid #353535;
            border-radius: 5px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .register-field input:focus {
            border-color: #c51d2b;
            box-shadow: 0 0 0 2px rgba(197, 29, 43, .15);
        }

        .register-field input::placeholder {
            color: #666;
        }

        .register-error {
            display: block;
            color: #ff6262;
            font-size: 12px;
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            padding: 14px;
            margin-top: 5px;
            background: #b51220;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .2s;
        }

        .register-button:hover {
            background: #df1d30;
            transform: translateY(-1px);
        }

        .register-login {
            margin-top: 24px;
            text-align: center;
            color: #999;
            font-size: 13px;
        }

        .register-login a {
            color: #e32636;
            font-weight: 700;
            text-decoration: none;
        }

        .register-login a:hover {
            color: #ff5967;
        }
    </style>

    <div>
        <h1 class="register-title">Criar conta</h1>

        <p class="register-description">
            Faça parte da comunidade Mortal Kombat Wiki.
        </p>

        @if (session('status'))
            <p style="color: #70d890; text-align: center; margin-bottom: 15px;">
                {{ session('status') }}
            </p>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="register-form">
            @csrf

            <div class="register-field">
                <label for="name">Nome de usuário</label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="Digite seu nome"
                    required
                    autofocus
                    autocomplete="name"
                >

                @error('name')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label for="email">E-mail</label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="seuemail@exemplo.com"
                    required
                    autocomplete="email"
                >

                @error('email')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label for="password">Senha</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Crie uma senha"
                    required
                    autocomplete="new-password"
                >

                @error('password')
                    <span class="register-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="register-field">
                <label for="password_confirmation">Confirmar senha</label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Digite a senha novamente"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="register-button">
                CRIAR MINHA CONTA
            </button>
        </form>

        <div class="register-login">
            Já possui uma conta?
            <a href="{{ route('login') }}">Entrar</a>
        </div>
    </div>

</x-layouts::auth>
