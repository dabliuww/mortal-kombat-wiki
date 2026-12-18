
<x-layouts::app :title="'Meu perfil'">

    <style>
        .profile-page {
            min-height: 100vh;
            padding: 35px;
            background: #0b0b0b;
            color: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .profile-header {
            margin-bottom: 28px;
        }

        .profile-header h1 {
            color: #fff;
            font-size: 30px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .profile-header p {
            margin-top: 8px;
            color: #999;
            font-size: 14px;
        }

        .profile-panel {
            max-width: 750px;
            padding: 30px;
            background: #151515;
            border: 1px solid #292929;
            border-top: 3px solid #b51220;
            border-radius: 8px;
        }

        .profile-avatar-area {
            display: flex;
            align-items: center;
            gap: 22px;
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            border: 3px solid #b51220;
            background: #242424;
            object-fit: cover;
        }

        .profile-avatar-placeholder {
            display: flex;
            width: 105px;
            height: 105px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 3px solid #b51220;
            background: #242424;
            color: #e32636;
            font-size: 35px;
            font-weight: bold;
        }

        .profile-avatar-info h2 {
            color: #fff;
            font-size: 17px;
            font-weight: bold;
        }

        .profile-avatar-info p {
            margin-top: 6px;
            color: #888;
            font-size: 12px;
        }

        .profile-field {
            margin-bottom: 22px;
        }

        .profile-field label {
            display: block;
            margin-bottom: 9px;
            color: #ddd;
            font-size: 13px;
            font-weight: bold;
        }

        .profile-field input {
            width: 100%;
            padding: 13px;
            background: #0c0c0c;
            border: 1px solid #353535;
            border-radius: 5px;
            color: #fff;
            outline: none;
        }

        .profile-field input:focus {
            border-color: #c51d2b;
        }

        .profile-field input[type="file"] {
            font-size: 12px;
        }

        .profile-field input[type="file"]::file-selector-button {
            padding: 8px 12px;
            margin-right: 12px;
            background: #292929;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }

        .profile-readonly {
            padding: 13px;
            background: #101010;
            border: 1px solid #292929;
            border-radius: 5px;
            color: #888;
            font-size: 14px;
        }

        .profile-error {
            display: block;
            margin-top: 7px;
            color: #ff6262;
            font-size: 12px;
        }

        .profile-success {
            padding: 12px;
            margin-bottom: 22px;
            background: rgba(40, 150, 80, .12);
            border: 1px solid #286b40;
            border-radius: 5px;
            color: #70d890;
            font-size: 13px;
        }

        .profile-button {
            padding: 14px 22px;
            background: #b51220;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            cursor: pointer;
            transition: .2s;
        }

        .profile-button:hover {
            background: #df1d30;
        }

        .profile-back {
            display: inline-block;
            margin-top: 22px;
            color: #e32636;
            font-size: 13px;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .profile-page {
                padding: 20px 14px;
            }

            .profile-panel {
                padding: 22px 17px;
            }

            .profile-avatar-area {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <main class="profile-page">

        <header class="profile-header">
            <h1>Meu perfil</h1>
            <p>Personalize suas informações na Mortal Kombat Wiki.</p>
        </header>

        <section class="profile-panel">

            @if (session('success'))
                <div class="profile-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST"
                action="{{ route('profile.update') }}"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="profile-avatar-area">

                    @if ($user->avatar)
                        <img
                            src="{{ asset('storage/' . $user->avatar) }}"
                            alt="Foto de perfil"
                            class="profile-avatar">
                    @else
                        <div class="profile-avatar-placeholder">
                            {{ $user->initials() }}
                        </div>
                    @endif

                    <div class="profile-avatar-info">
                        <h2>{{ $user->name }}</h2>
                        <p>Foto de perfil da sua conta</p>
                    </div>

                </div>

                <div class="profile-field">
                    <label for="avatar">Foto de perfil</label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/*">

                    @error('avatar')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="name">Nome de usuário</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="255">

                    @error('name')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label>E-mail</label>

                    <div class="profile-readonly">
                        {{ $user->email }}
                    </div>
                </div>

                <div class="profile-field">
                    <label>Data de cadastro</label>

                    <div class="profile-readonly">
                        {{ $user->created_at->format('d/m/Y') }}
                    </div>
                </div>

                <button type="submit" class="profile-button">
                    SALVAR ALTERAÇÕES
                </button>

            </form>

        </section>

        <a href="{{ route('dashboard') }}" class="profile-back">
            ← Voltar ao painel
        </a>

    </main>

</x-layouts::app>
