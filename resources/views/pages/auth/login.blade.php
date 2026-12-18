
<x-layouts::auth :title="'Entrar'">

    <style>
        .login-title {
            color: #fff;
            font-size: 25px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 7px;
        }

        .login-description {
            color: #999;
            font-size: 13px;
            text-align: center;
            margin-bottom: 28px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .login-field label {
            display: block;
            color: #ddd;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-field input {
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

        .login-field input:focus {
            border-color: #c51d2b;
            box-shadow: 0 0 0 2px rgba(197, 29, 43, .15);
        }

        .login-field input::placeholder {
            color: #666;
        }

        .login-error {
            display: block;
            color: #ff6262;
            font-size: 12px;
            margin-top: 6px;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #aaa;
        }

        .login-options a {
            color: #e32636;
            text-decoration: none;
        }

        .login-options a:hover {
            color: #ff5967;
        }

        .login-button {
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

        .login-button:hover {
            background: #df1d30;
            transform: translateY(-1px);
        }

        .login-register {
            margin-top: 24px;
            text-align: center;
            color: #999;
            font-size: 13px;
        }

        .login-register a {
            color: #e32636;
            font-weight: 700;
            text-decoration: none;
        }

        .login-register a:hover {
            color: #ff5967;
        }
    </style>

    <div>
        <h1 class="login-title">Bem-vindo de volta</h1>

        <p class="login-description">
            Entre na sua conta da Mortal Kombat Wiki.
        </p>

        @if (session('status'))
            <p style="color: #70d890; text-align: center; margin-bottom: 15px;">
                {{ session('status') }}
            </p>
        @endif

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="login-form">
            @csrf

            <div class="login-field">
                <label for="email">E-mail</label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="seuemail@exemplo.com"
                    required
                    autofocus
                    autocomplete="email"
                >

                @error('email')
                    <span class="login-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-field">
                <label for="password">Senha</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Digite sua senha"
                    required
                    autocomplete="current-password"
                >

                @error('password')
                    <span class="login-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="login-options">
                <label style="display: flex; align-items: center; gap: 7px; cursor: pointer;">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    Lembrar de mim
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        Esqueceu a senha?
                    </a>
                @endif
            </div>

            <button type="submit" class="login-button">
                ENTRAR NA CONTA
            </button>
        </form>

        <div class="login-register">
            Ainda não possui uma conta?
            <a href="{{ route('register') }}">Cadastre-se</a>
        </div>
    </div>

</x-layouts::auth>
