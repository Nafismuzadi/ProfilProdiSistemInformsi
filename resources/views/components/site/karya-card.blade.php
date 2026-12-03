@props(['badge' => null, 'tahun' => null, 'judul', 'meta' => null, 'lecturer' => null, 'accent' => 'bg-pale2'])

@php
    // Ornamen ikut warna card, bukan amber tetap.
    $ornament = match ($accent) {
        'bg-teal' => 'bg-teal',
        'bg-amber' => 'bg-amber',
        default => 'bg-pale2',
    };

    // pale2 gelap di dark, jadi teksnya pakai ink (yang flip), bukan onaccent.
    $headerText = $accent === 'bg-pale2' ? 'text-ink' : 'text-onaccent';
@endphp

<article class="group relative flex h-full flex-col border-[2px] border-ink bg-white hard-shadow-sm card-lift">
    {{-- plus keluar frame kanan-tengah, warna senada card --}}
    <span class="pointer-events-none absolute -right-[9px] top-1/2 z-20 h-4 w-4" aria-hidden="true">
        <span class="absolute left-1/2 top-0 h-full w-[6px] -translate-x-1/2 border-[2px] border-ink {{ $ornament }}"></span>
        <span class="absolute left-0 top-1/2 h-[6px] w-full -translate-y-1/2 border-[2px] border-ink {{ $ornament }}"></span>
    </span>

    {{-- header: warna card + grid kotak-kotak --}}
    <div class="relative flex items-center gap-1.5 border-b-[2px] border-ink {{ $accent }} px-2.5 py-2 {{ $headerText }} grid-tile">
        @if ($badge)
            <span class="relative z-10 border-2 border-ink bg-white px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-ink">
                {{ $badge }}
            </span>
        @endif
        @if ($tahun)
            <span class="relative z-10 ml-auto font-display text-[12px] leading-none">{{ $tahun }}</span>
        @endif
    </div>

    <div class="relative flex flex-1 flex-col p-3">
        <h3 class="relative z-10 line-clamp-3 min-h-[3.4em] break-words text-[13px] font-bold leading-snug">{{ $judul }}</h3>

        @if ($meta)
            <p class="relative z-10 mt-1.5 line-clamp-1 text-[11px] font-medium text-ink/60 dark:text-slate-400">{{ $meta }}</p>
        @endif

        @if ($lecturer)
            <a href="{{ route('lecturers.show', $lecturer->slug) }}"
               class="relative z-10 mt-auto pt-2.5 text-[10px] font-bold uppercase tracking-wider text-ink/70 underline decoration-2 underline-offset-2 hover:text-ink dark:text-slate-300 dark:hover:text-white">
                {{ $lecturer->nama_lengkap }}
            </a>
        @endif
    </div>
</article>
