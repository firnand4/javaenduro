<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — JavaEnduro</title>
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
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('home') }}" class="brand" target="_blank">@include('partials.brand-mark')</a>
        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.branding.edit') }}" class="{{ request()->routeIs('admin.branding.*') ? 'active' : '' }}">Logo Situs</a>
            <a href="{{ route('admin.hero.edit') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">Video Beranda</a>
            <a href="{{ route('admin.routes.index') }}" class="{{ request()->routeIs('admin.routes.*') ? 'active' : '' }}">Rute &amp; Trek</a>
            <a href="{{ route('admin.schedule.index') }}" class="{{ request()->routeIs('admin.schedule.*') ? 'active' : '' }}">Jadwal Event</a>
            <a href="{{ route('admin.posters.index') }}" class="{{ request()->routeIs('admin.posters.*') ? 'active' : '' }}">Validasi Poster</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>
        </nav>
        <div class="admin-whoami">
            <span class="admin-whoami-name">{{ auth()->user()->name }}</span>
            <span class="status-badge approved">Superadmin</span>
        </div>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="admin-logout">Keluar</button>
        </form>
        <button type="button" class="admin-logout js-admin-theme-toggle" style="margin-top:-1rem;">Ganti Tema (Dark / Light)</button>
    </aside>
    <main class="admin-main">
        @if (session('status'))
            <div class="admin-alert">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
<script>
    (function () {
        var btn = document.querySelector('.js-admin-theme-toggle');
        if (!btn) return;
        function syncLabel() {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            btn.textContent = isDark ? '☀ Mode Terang' : '☾ Mode Gelap';
        }
        btn.addEventListener('click', function () {
            var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) document.documentElement.removeAttribute('data-theme');
            else document.documentElement.setAttribute('data-theme', 'dark');
            try { localStorage.setItem('je_theme', isDark ? 'light' : 'dark'); } catch (e) {}
            syncLabel();
        });
        syncLabel();
    })();
</script>
</body>
</html>
