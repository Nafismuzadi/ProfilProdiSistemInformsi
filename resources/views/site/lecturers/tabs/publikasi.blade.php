@if ($lecturer->publications->isEmpty())
    <x-site.empty-state title="Belum ada publikasi" message="Publikasi ilmiah dosen belum diisi." />
@else
    <div class="space-y-4">
        @foreach ($lecturer->publications as $publication)
            @php
                $publicationUrl = $publication->url ?: ($publication->doi ? 'https://doi.org/'.$publication->doi : null);
            @endphp

            <article class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
                <div class="flex items-start gap-3">
                    <span class="shrink-0 border-2 border-ink bg-amber px-2 py-1 text-[10px] font-bold text-onaccent">
                        {{ $publication->tahun ?: '—' }}
                    </span>

                    <div class="min-w-0">
                        <h3 class="text-[13.5px] font-bold leading-snug">
                            @if ($publicationUrl)
                                <a href="{{ $publicationUrl }}" target="_blank" rel="noopener" class="hover:text-teal">
                                    {{ $publication->judul }}
                                </a>
                            @else
                                {{ $publication->judul }}
                            @endif
                        </h3>

                        <p class="mt-1 text-[11.5px] text-ink/60 dark:text-slate-400">
                            {{ $publication->jurnal ?: '—' }}
                            @if ($publication->jenis)
                                &middot; {{ $publication->jenis }}
                            @endif
                        </p>

                        @if ($publication->penulis)
                            <p class="mt-1 text-[11px] text-ink/60 dark:text-slate-400">{{ $publication->penulis }}</p>
                        @endif

                        <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                            @if ($publication->indeks)
                                <span class="border-2 border-ink bg-pale2 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-ink">
                                    {{ $publication->indeks }}
                                </span>
                            @endif

                            @if ($publication->doi)
                                <span class="border-2 border-ink bg-white px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400">
                                    DOI: {{ $publication->doi }}
                                </span>
                            @endif

                            @if ($publicationUrl)
                                <a href="{{ $publicationUrl }}" target="_blank" rel="noopener"
                                   class="border-2 border-ink bg-teal px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-onaccent">
                                    Buka &nearr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
