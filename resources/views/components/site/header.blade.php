@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Dosen', 'url' => route('lecturers.index'), 'active' => request()->routeIs('lecturers.*')],
        ['label' => 'Profil Prodi', 'url' => route('prodi'), 'active' => request()->routeIs('prodi')],
    ];
    $prodiName = \App\Models\SiteSetting::value('prodi_name', 'Sistem Informasi');
@endphp

<header class="sticky top-0 z-50 border-b-[3px] border-ink bg-white">
    <div class="mx-auto flex h-16 max-w-[1200px] items-center gap-2 px-4 sm:h-[74px] sm:gap-4 sm:px-5 md:gap-6 lg:px-7">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 sm:gap-3">
            <span class="flex shrink-0 items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $prodiName }}"
                     width="320" height="211"
                     class="h-6 w-auto max-w-full object-contain [filter:drop-shadow(3px_3px_0_rgba(29,41,57,0.28))] sm:h-8 dark:[filter:drop-shadow(3px_3px_0_rgba(0,0,0,0.55))]"
                     loading="eager" decoding="async">
            </span>
            <span class="min-w-0">
                <span class="block truncate font-display text-[11px] uppercase leading-tight sm:text-sm">{{ $prodiName }}</span>
                <span class="mt-0.5 block truncate text-[8px] font-bold uppercase tracking-[0.14em] text-ink/60 dark:text-slate-400 sm:mt-1 sm:text-[9.5px]">Profil Dosen</span>
            </span>
        </a>

        <nav class="ml-auto hidden items-center gap-1.5 md:flex" aria-label="Navigasi utama">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @class([
                       'border-2 px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider transition',
                       'border-ink bg-contrast text-teal shadow-[3px_3px_0_#FFB300]' => $item['active'],
                       'border-transparent hover:border-ink hover:bg-pale' => ! $item['active'],
                   ])
                   @if ($item['active']) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <button type="button" data-theme-toggle
                class="hidden h-10 w-10 shrink-0 place-items-center border-2 border-ink bg-white shadow-hard-3 transition hover:bg-pale active:translate-x-[3px] active:translate-y-[3px] active:shadow-none md:grid"
                aria-label="Ganti mode gelap atau terang">
            <svg class="dark:hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
            </svg>
            <svg class="hidden dark:block" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
            </svg>
        </button>

        <a href="{{ route('lecturers.index') }}"
           class="ml-auto grid h-10 w-10 shrink-0 place-items-center border-2 border-ink bg-amber text-onaccent shadow-hard-3 transition active:translate-x-[3px] active:translate-y-[3px] active:shadow-none md:ml-0"
           aria-label="Cari dosen">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
            </svg>
        </a>

        <details class="relative md:hidden">
            <summary class="grid h-10 w-10 cursor-pointer list-none place-items-center border-2 border-ink bg-white shadow-hard-3 [&::-webkit-details-marker]:hidden" aria-label="Buka menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </summary>
            <div class="absolute right-0 mt-3 w-[min(15rem,calc(100vw-2.5rem))] border-[3px] border-ink bg-white p-2 shadow-hard-6">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       @class([
                           'block border-2 px-3 py-2.5 text-xs font-bold uppercase tracking-wider',
                           'border-ink bg-contrast text-teal' => $item['active'],
                           'border-transparent hover:border-ink hover:bg-pale' => ! $item['active'],
                       ])>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <button type="button" data-theme-toggle
                        class="mt-1 flex w-full items-center gap-2 border-2 border-ink bg-white px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider transition hover:bg-pale">
                    <svg class="dark:hidden" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
                    </svg>
                    <svg class="hidden dark:block" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                    <span class="dark:hidden">Mode Gelap</span>
                    <span class="hidden dark:inline">Mode Terang</span>
                </button>
            </div>
        </details>
    </div>
</header>
