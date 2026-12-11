<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'Kholik Rent Car')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg site-nav">
        <div class="container nav-container">
            <a class="navbar-brand brand-lockup" href="{{ route('home') }}">
                <img class="brand-mark" src="{{ asset('images/logo-KRC-12.png') }}" alt="Logo Kholik Rent Car">
                <span class="brand-text"><strong>KHOLIK RENT CAR</strong><small>SELF DRIVER &amp; WITH DRIVER</small><small>Phone/WhatsApp : 0851-6134-2107</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka menu navigasi"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Profile</a>
                <a class="nav-link {{ request()->routeIs('armada*') ? 'active' : '' }}" href="{{ route('armada') }}">Armada</a>
                <a class="nav-link {{ request()->routeIs('berita*') ? 'active' : '' }}" href="{{ route('berita') }}">Berita</a>
                <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.login') }}">Admin</a>
            </div></div>
        </div>
    </nav>
    <main>@yield('content')</main>
    <footer class="site-footer text-center text-secondary"><div class="container">© {{ date('Y') }} Kholik Rent Car · Self Driver &amp; With Driver <a class="ms-2 text-secondary" href="{{ route('admin.login') }}">Admin</a></div></footer>
</body>
</html>
