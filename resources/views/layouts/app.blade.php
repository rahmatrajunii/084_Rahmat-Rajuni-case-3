<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1f3b">
        <title>RuangStok · Inventaris</title>
        <base href="/">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body>
        <div class="app-shell" x-data="{ mobileMenuOpen: false }">
            <aside class="sidebar">
                <a class="brand" href="{{ route('dashboard') }}" aria-label="RuangStok - beranda">
                    <span class="brand-mark">
                        <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M7 9.5h18v16H7zM11 6.5h10v3H11zM12 14h8M12 18h8M12 22h5" /></svg>
                    </span>
                    <span class="brand-copy"><strong>ruang<span>stok</span></strong><small>INVENTARIS LEBIH RAPI</small></span>
                </a>

                <div class="sidebar-label">MENU UTAMA</div>
                <nav class="side-nav" aria-label="Navigasi utama">
                    <a class="side-link is-active" href="{{ route('dashboard') }}#inventaris">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5zM4.5 7.8 12 12l7.5-4.2M12 12v8.5M8 5.2l8 4.6" /></svg>
                        <span>Data inventaris</span>
                    </a>
                </nav>

                <div class="sidebar-bottom">
                    <div class="sidebar-profile">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="profile-copy"><strong>{{ auth()->user()->name }}</strong><span>Pengelola</span></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="logout-icon" type="submit" aria-label="Keluar" title="Keluar">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="page-column">
                <header class="mobile-topbar">
                    <a class="brand" href="{{ route('dashboard') }}" aria-label="RuangStok">
                        <span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M7 9.5h18v16H7zM11 6.5h10v3H11zM12 14h8M12 18h8M12 22h5" /></svg></span>
                        <span class="brand-copy"><strong>ruang<span>stok</span></strong></span>
                    </a>
                    <button class="mobile-menu-toggle" type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" aria-label="Buka menu">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
                    </button>
                </header>

                <div class="mobile-menu" x-show="mobileMenuOpen" x-transition x-cloak>
                    <a href="{{ route('dashboard') }}#inventaris">Data inventaris</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
                </div>

                <header class="topbar">
                    <div>
                        <p class="topbar-date">{{ now()->format('d.m.Y') }}</p>
                    </div>
                    <div class="topbar-user">
                        <span class="online-dot"></span>
                        <span>Halo, {{ Str::before(auth()->user()->name, ' ') }}</span>
                        <div class="avatar avatar-small">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    </div>
                </header>

                <main class="main-content">
                    @yield('content')
                </main>
            </div>
        </div>

        <div class="toast" x-data="{ visible: false, message: '' }" x-on:notify.window="message = $event.detail.message; visible = true; setTimeout(() => visible = false, 3500)" x-show="visible" x-transition x-cloak role="status" aria-live="polite">
            <span class="toast-check">✓</span><span x-text="message"></span>
        </div>

        @livewireScripts
        @fluxScripts
    </body>
</html>
