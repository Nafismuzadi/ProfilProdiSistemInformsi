@if ($lecturer->communityServices->isEmpty())
    <x-site.empty-state title="Belum ada pengabdian" message="Data pengabdian kepada masyarakat belum diisi." />
@else
    <div class="space-y-4">
        @foreach ($lecturer->communityServices as $service)
            <article class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="border-2 border-ink bg-amber px-2 py-1 text-[10px] font-bold text-onaccent">{{ $service->tahun ?: '—' }}</span>
                    @if ($service->lokasi)
                        <span class="border-2 border-ink bg-pale px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-ink">
                            {{ $service->lokasi }}
                        </span>
                    @endif
                </div>

                <h3 class="mt-3 text-[13.5px] font-bold leading-snug">{{ $service->judul }}</h3>

                @if ($service->sumber_dana)
                    <p class="mt-1.5 text-[11.5px] text-ink/60 dark:text-slate-400">Sumber dana: {{ $service->sumber_dana }}</p>
                @endif
            </article>
        @endforeach
    </div>
@endif
