@if (filament()->auth()->check())
    <a href="{{ route('home') }}" class="nb-site-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
            <path d="M15 3h6v6"/><path d="M10 14 21 3"/>
        </svg>
        <span class="nb-site-link-label">Lihat Situs</span>
    </a>
@endif
