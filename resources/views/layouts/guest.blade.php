<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1f3b">
        <title>{{ $title ?? 'Masuk' }} · RuangStok</title>
        <base href="/">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="auth-page">
        <main class="auth-shell">
            <section class="auth-card">
                <a class="brand auth-brand" href="{{ route('login') }}" aria-label="RuangStok - masuk">
                    <span class="brand-mark"><svg viewBox="0 0 32 32" aria-hidden="true"><path d="M7 9.5h18v16H7zM11 6.5h10v3H11zM12 14h8M12 18h8M12 22h5" /></svg></span>
                    <span class="brand-copy"><strong>ruang<span>stok</span></strong><small>INVENTARIS LEBIH RAPI</small></span>
                </a>
                {{ $slot ?? '' }}
                <p class="auth-legal">Dengan melanjutkan, kamu menyetujui penggunaan RuangStok untuk pengelolaan inventaris.</p>
            </section>
        </main>
        @livewireScripts
        @fluxScripts
    </body>
</html>
