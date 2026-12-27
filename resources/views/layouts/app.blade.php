<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ServisinID')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:ital,wght@0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<header class="topbar">
    <div class="topbar-inner">
        @guest
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-dot" aria-hidden="true"></span>Servisin<span>ID</span>
            </a>
        @else
            <a class="brand" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('teknisi.dashboard') }}">
                <span class="brand-dot" aria-hidden="true"></span>Servisin<span>ID</span>
            </a>
        @endguest

        <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav">Menu</button>

        <nav class="nav" id="main-nav">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.incoming') }}" class="{{ request()->routeIs('admin.incoming') ? 'is-active' : '' }}">Order Masuk</a>
                    <a href="{{ route('admin.workshop') }}" class="{{ request()->routeIs('admin.workshop') ? 'is-active' : '' }}">Pengecekan</a>
                    <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services') ? 'is-active' : '' }}">Layanan</a>
                    <a href="{{ route('admin.technicians') }}" class="{{ request()->routeIs('admin.technicians') ? 'is-active' : '' }}">Teknisi</a>
                    <a href="{{ route('admin.report') }}" class="{{ request()->routeIs('admin.report') ? 'is-active' : '' }}">Laporan</a>
                @else
                    <a href="{{ route('teknisi.dashboard') }}" class="{{ request()->routeIs('teknisi.dashboard') ? 'is-active' : '' }}">Dashboard</a>
                    <a href="{{ route('teknisi.report') }}" class="{{ request()->routeIs('teknisi.report') ? 'is-active' : '' }}">Gaji &amp; Laporan</a>
                @endif
                <form method="post" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="nav-logout">Keluar</button>
                </form>
            @else
                <a href="{{ route('home') }}#layanan">Layanan</a>
                <a href="{{ route('home') }}#pesan">Pesan Servis</a>
                <a href="/login" class="nav-cta">Masuk</a>
            @endauth
        </nav>
    </div>
</header>

<main>@yield('content')</main>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
@yield('scripts')
</body>
</html>
