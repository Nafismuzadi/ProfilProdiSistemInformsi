@if ($paginator->hasPages())
    <nav class="mt-10 flex flex-wrap items-center gap-2" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="cursor-not-allowed border-2 border-ink/30 px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider text-ink/40 dark:border-slate-600 dark:text-slate-500">
                &lsaquo; <span class="hidden sm:inline">Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="border-2 border-ink bg-white px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider shadow-hard-3 transition hover:bg-pale">
                &lsaquo; <span class="hidden sm:inline">Sebelumnya</span>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-xs font-bold text-ink/60 dark:text-slate-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="border-2 border-ink bg-contrast px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider text-teal shadow-[3px_3px_0_#FFB300]">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="border-2 border-ink bg-white px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider shadow-hard-3 transition hover:bg-pale">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="border-2 border-ink bg-amber px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider text-onaccent shadow-hard-3 transition hover:bg-amber/90">
                <span class="hidden sm:inline">Berikutnya</span> &rsaquo;
            </a>
        @else
            <span class="cursor-not-allowed border-2 border-ink/30 px-3 py-2 text-[10.5px] font-bold uppercase tracking-wider text-ink/40 dark:border-slate-600 dark:text-slate-500">
                <span class="hidden sm:inline">Berikutnya</span> &rsaquo;
            </span>
        @endif
    </nav>
@endif
