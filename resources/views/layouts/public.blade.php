<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Profil Dosen — Sistem Informasi')</title>
    <meta name="description" content="@yield('description', 'Website profil dosen Program Studi Sistem Informasi. Jelajahi profil, bidang keahlian, publikasi, dan penelitian dosen.')">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">

    <script>
        (function () {
            try {
                var stored = localStorage.getItem('theme');
                var dark = stored ? stored === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', dark);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        // Overlay loading antar halaman: tampil dari paint pertama bila flag
        // dari halaman sebelumnya ada, supaya tidak ada kedipan konten.
        (function () {
            try {
                if (sessionStorage.getItem('page-loading')) {
                    sessionStorage.removeItem('page-loading');
                    document.documentElement.classList.add('page-loading-active');

                    // Pengaman: kalau bundle JS gagal dimuat, overlay tetap hilang.
                    setTimeout(function () {
                        document.documentElement.classList.remove('page-loading-active');
                    }, 12000);
                }
            } catch (e) {}
        })();
    </script>
</head>
<body class="bg-white font-sans text-ink antialiased">
    @if (request()->routeIs('home'))
        <script>
            try {
                if (localStorage.getItem('splash-seen') || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    document.documentElement.classList.add('splash-seen');
                } else {
                    // Pengaman: kalau bundle JS gagal dimuat, overlay tetap hilang.
                    setTimeout(function () {
                        document.documentElement.classList.add('splash-seen');
                    }, 15000);
                }
            } catch (e) {}
        </script>
        <div id="splash" data-splash
             data-src="{{ asset('lottie/welcome.json') }}"
             data-wasm="{{ asset('lottie/dotlottie-player.wasm') }}"
             class="splash" role="status" aria-label="Memuat">
            <canvas class="splash-canvas"></canvas>
        </div>
        <noscript><style>.splash { display: none; }</style></noscript>
    @endif

    <div id="page-loading" data-page-loading
         data-src="{{ asset('lottie/walk.lottie') }}"
         data-wasm="{{ asset('lottie/dotlottie-player.wasm') }}"
         class="page-loading" role="status" aria-live="polite" aria-label="Memuat halaman">
        <div class="page-loading-card">
            <div class="page-loading-dots" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
            <canvas class="page-loading-canvas"></canvas>
            <p class="page-loading-title">Sebentar ya</p>
            <p class="page-loading-text">Halaman sedang disiapkan&hellip;</p>
        </div>
    </div>
    <noscript><style>.page-loading { display: none; }</style></noscript>

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:border-[3px] focus:border-ink focus:bg-amber focus:px-4 focus:py-2 focus:text-xs focus:font-bold focus:uppercase focus:tracking-wider">
        Lewati ke konten
    </a>

    @include('components.site.header')

    <main id="konten">
        @yield('content')
    </main>

    @include('components.site.footer')

    <div id="offline" data-offline hidden
         data-src="{{ asset('lottie/offline.json') }}"
         data-wasm="{{ asset('lottie/dotlottie-player.wasm') }}"
         class="offline" role="alert" aria-live="assertive">
        <div class="offline-card">
            <p class="offline-title">Koneksi internet terputus</p>
            <canvas class="offline-canvas"></canvas>
            <p class="offline-text">Periksa jaringan Anda. Pemberitahuan ini akan hilang otomatis saat koneksi kembali.</p>
        </div>
    </div>

    @auth
        @if (auth()->user()->isAdmin() && auth()->user()->is_active)
            <a href="/admin" data-scroll-toggle class="fixed bottom-4 right-4 z-50 inline-flex items-center gap-2 border-2 border-teal bg-contrast px-3 py-2.5 text-[11px] font-bold uppercase tracking-wider text-teal shadow-[4px_4px_0_#FFB300] transition duration-200 hover:-translate-x-0.5 hover:-translate-y-0.5 sm:bottom-5 sm:right-5 sm:px-4 sm:py-3">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>
                </svg>
                Panel Admin
            </a>
        @endif
    @endauth
</body>
</html>
