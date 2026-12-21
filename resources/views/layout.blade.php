<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; background: #fff; color: #111; }
        header { border-bottom: 1px solid #777; padding: 22px 0 18px; }
        h1 { margin: 0; font-size: 28px; }
        nav { margin-top: 35px; border-top: 1px solid #777; border-bottom: 1px solid #777; padding: 9px 0; color: #7623a8; }
        nav a { color: #1b56c4; text-decoration: underline; margin-right: 8px; }
        nav form { display: inline; }
        main { padding: 24px 0; }
        .container { width: 100%; }
        table { border-collapse: collapse; min-width: 760px; }
        th, td { border: 1px solid #777; padding: 7px 10px; text-align: left; }
        th { background: #eee; }
        a.button, button, input, textarea { font-family: inherit; }
        .button { color: #1b56c4; }
        .message { background: #dff0d8; border: 1px solid #ffffff; padding: 8px; margin-bottom: 12px; max-width: 760px; }
        .errors { color: #b00020; margin-bottom: 12px; }
        .form-box { border: 1px solid #777; width: 470px; padding: 14px; }
        .form-row { margin-bottom: 10px; }
        label { display: block; margin-bottom: 3px; }
        input, textarea, select { width: 300px; box-sizing: border-box; }
        textarea { height: 70px; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>Data Siswa</h1>
        </div>
    </header>
    <nav>
        <a href="{{ route('siswas.index') }}">Data Siswa</a> |
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="border:0;background:none;color:#5d2bb3;text-decoration:underline;padding:0;cursor:pointer;">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a> |
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
    <main>
        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
