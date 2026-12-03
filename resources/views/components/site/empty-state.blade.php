@props(['title' => 'Belum ada data', 'message' => null])

<div class="border-[3px] border-dashed border-ink/40 bg-pale/50 px-6 py-12 text-center">
    <div class="mx-auto grid h-14 w-14 place-items-center border-[3px] border-ink bg-white shadow-hard-3">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
    </div>
    <h3 class="mt-4 font-display text-sm uppercase tracking-wide">{{ $title }}</h3>
    @if ($message)
        <p class="mx-auto mt-2 max-w-md text-[12.5px] text-ink/60 dark:text-slate-400">{{ $message }}</p>
    @endif
</div>
