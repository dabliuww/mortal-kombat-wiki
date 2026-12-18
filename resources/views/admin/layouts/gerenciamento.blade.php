<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Mortal Kombat Wiki</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0b0b0d;
            color: #f1eee9;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            padding: 35px 5%;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .voltar {
            display: inline-block;
            color: #ff4545;
            text-decoration: none;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .voltar:hover {
            color: #ff8585;
        }

        .header-label {
            display: block;
            color: #e32636;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        h2 {
            font-size: 19px;
            margin-bottom: 15px;
        }

        p {
            line-height: 1.7;
        }

        .subtitle {
            color: #999;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .panel {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat {
            background: #151515;
            border: 1px solid #292929;
            border-radius: 9px;
            padding: 24px;
        }

        .stat span {
            color: #999;
            font-size: 13px;
        }

        .stat strong {
            display: block;
            font-size: 32px;
            margin-top: 12px;
        }

        .red {
            color: #ff4545;
        }

        .muted {
            color: #888;
            font-size: 13px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 7px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .success {
            color: #45c879;
            background: rgba(69,200,121,.08);
            border: 1px solid rgba(69,200,121,.25);
        }

        .error {
            color: #ff4545;
            background: rgba(255,69,69,.08);
            border: 1px solid rgba(255,69,69,.25);
        }

        .btn {
            display: inline-block;
            background: #b51220;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background: #d21b2b;
        }

        .secondary {
            background: #292929;
        }

        .secondary:hover {
            background: #383838;
        }

        input, select {
            background: #101012;
            color: #eee;
            border: 1px solid #333;
            border-radius: 6px;
            padding: 13px 15px;
            font-size: 14px;
            outline: none;
            color-scheme: dark;
        }

        input:focus, select:focus {
            border-color: #b51220;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .filters input {
            flex: 1;
            min-width: 180px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            background: #292929;
            color: #bbb;
            font-size: 11px;
            font-weight: bold;
        }

        .status-admin {
            background: rgba(181,18,32,.15);
            color: #ff4545;
        }

        .avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #b51220;
            flex-shrink: 0;
        }

        .avatar-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #2b171a;
            color: #ff4545;
            font-size: 28px;
            font-weight: bold;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .profile div {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .profile h2 {
            margin-bottom: 8px;
        }

        .profile p {
            margin-bottom: 8px;
        }

        .danger {
            border-color: #743039;
        }

        .danger h2 {
            color: #ff4545;
        }

        .comment {
            padding: 22px;
            border-bottom: 1px solid #292929;
        }

        .comment:last-child {
            border-bottom: none;
        }

        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        .comment-content {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            color: #ddd;
            line-height: 1.7;
            margin: 15px 0;
        }

        .comment-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
        }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #999;
        }

        footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            padding: 25px 0;
        }

        @media (max-width: 700px) {
            body {
                padding: 25px 15px;
            }

            h1 {
                font-size: 26px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .profile {
                flex-direction: column;
                align-items: flex-start;
            }

            .filters input, .filters select {
                width: 100%;
            }
        }
    </style>
    <link rel="icon" type="image/png" href="/favicon.png?v=3">
</head>

<body>

    <main class="container">

        @yield('cabecalho')

        @if (session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $erro)
                    <p>{{ $erro }}</p>
                @endforeach
            </div>
        @endif

        @yield('conteudo')

        <footer>
            Mortal Kombat Wiki &copy; {{ date('Y') }} — Área administrativa
        </footer>

    </main>

</body>
</html>