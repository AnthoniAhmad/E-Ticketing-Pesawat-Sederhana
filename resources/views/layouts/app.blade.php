<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Anthoni Maskapai') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/anthoni.css') }}">
    <script defer src="{{ asset('assets/anthoni.js') }}"></script>
</head>
<body>
<header class="topbar">
    <div class="container topbar__inner">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand__name">Anthoni Maskapai</span>
        </a>

        <nav class="nav">
            <a class="nav__link" href="{{ route('user.flights.index') }}">Cari Penerbangan</a>
            @auth
                @if(auth()->user()?->role?->slug === 'admin')
                    <a class="nav__link" href="{{ route('admin.transactions.index') }}">Monitoring Transaksi</a>
                @else
                    <a class="nav__link" href="{{ route('user.transactions.index') }}">Transaksi</a>
                @endif
                <a class="nav__link" href="{{ route('user.profile.show') }}">Profil</a>
                @if(auth()->user()?->role?->slug === 'admin')
                    <a class="nav__link nav__link--pill" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="post" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button class="nav__link" type="submit" style="background:transparent">Logout</button>
                </form>
            @else
                <a class="nav__link" href="{{ route('login') }}">Login</a>
                <a class="nav__link nav__link--pill" href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </div>
</header>

<main class="container main">
    @if(session('status'))
        <div class="alert alert--info">{{ session('status') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert--danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div class="muted">© {{ date('Y') }} Anthoni Maskapai</div>
    </div>
</footer>
</body>
</html>

