<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kontributor') — JavaEnduro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <script>
        (function () {
            try {
                if (localStorage.getItem('je_theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>
<header class="contrib-topbar">
    <a href="{{ route('home') }}" class="brand">@include('partials.brand-mark')</a>
    <div class="admin-whoami" style="flex-direction:row; align-items:center; border:none; background:none; padding:0;">
        <button type="button" class="theme-toggle js-contrib-theme-toggle" aria-label="Dark / Light Mode" title="Dark / Light Mode">
            <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        </button>
        <span class="admin-whoami-name">{{ auth()->user()->name }}</span>
        <span class="status-badge {{ auth()->user()->isSuperadmin() ? 'approved' : 'pending' }}">{{ ucfirst(auth()->user()->role) }}</span>
        <form method="POST" action="{{ route('contributor.logout') }}">
            @csrf
            <button type="submit" class="admin-logout" style="cursor:pointer;">Keluar</button>
        </form>
    </div>
</header>
<main class="contrib-main">
    @if (session('status'))
        <div class="admin-alert">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
<script>
    (function () {
        var btn = document.querySelector('.js-contrib-theme-toggle');
        if (!btn) return;
        btn.addEventListener('click', function () {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) document.documentElement.removeAttribute('data-theme');
            else document.documentElement.setAttribute('data-theme', 'dark');
            try { localStorage.setItem('je_theme', isDark ? 'light' : 'dark'); } catch (e) {}
        });
    })();
</script>
</body>
</html>
