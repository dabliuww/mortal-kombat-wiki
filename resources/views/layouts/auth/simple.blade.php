
<!DOCTYPE html>
<html lang="pt-BR" class="dark">
<head>
    @include('partials.head')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mortal Kombat Wiki' }} | Mortal Kombat Wiki</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(ellipse at top, rgba(150, 0, 0, .16), transparent 55%),
                #090909;
            color: #f2f2f2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .auth-container {
            width: 100%;
            max-width: 430px;
        }

        .auth-brand {
            display: block;
            text-align: center;
            text-decoration: none;
            margin-bottom: 28px;
        }

        .auth-brand-title {
            color: #fff;
            font-size: 27px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .auth-brand-title span {
            color: #e32636;
        }

        .auth-brand-subtitle {
            display: block;
            color: #777;
            font-size: 10px;
            letter-spacing: 4px;
            margin-top: 7px;
            text-transform: uppercase;
        }

        .auth-panel {
            background: #141414;
            border: 1px solid #292929;
            border-top: 3px solid #b51220;
            border-radius: 9px;
            padding: 32px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, .45);
        }

        .auth-panel h1,
        .auth-panel h2 {
            color: #fff !important;
        }

        .auth-panel p {
            color: #999 !important;
        }

        .auth-back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #777;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }

        .auth-back:hover {
            color: #e32636;
        }

        @media (max-width: 480px) {
            .auth-panel {
                padding: 25px 20px;
            }

            .auth-brand-title {
                font-size: 23px;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>
    <main class="auth-page">
        <div class="auth-container">

            <a href="{{ route('home') }}" class="auth-brand">
                <div class="auth-brand-title">
                    MORTAL KOMBAT <span>WIKI</span>
                </div>

                
            </a>

            <section class="auth-panel">
                {{ $slot }}
            </section>

            <a href="{{ route('home') }}" class="auth-back">
                ← Voltar para a página inicial
            </a>

        </div>
    </main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
