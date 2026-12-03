@if ($lecturer->researches->isEmpty())
    <x-site.empty-state title="Belum ada penelitian" message="Data penelitian dosen belum diisi." />
@else
    <div class="space-y-4">
        @foreach ($lecturer->researches as $research)
            <article class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="border-2 border-ink bg-contrast px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-teal">
                        {{ $research->tahun ?: '—' }}
                    </span>
                    <span class="border-2 border-ink px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-onaccent {{ $research->status === 'selesai' ? 'bg-teal' : 'bg-amber' }}">
                        {{ ucfirst($research->status) }}
                    </span>
                    @if ($research->skema)
                        <span class="border-2 border-ink bg-pale2 px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-ink">
                            {{ $research->skema }}
                        </span>
                    @endif
                </div>

                <h3 class="mt-3 text-[13.5px] font-bold leading-snug">{{ $research->judul }}</h3>

                <div class="mt-2 flex flex-wrap gap-x-5 gap-y-1 text-[11.5px] text-ink/60 dark:text-slate-400">
                    @if ($research->sumber_dana)
                        <span>Sumber dana: <strong class="font-semibold text-ink/80 dark:text-slate-300">{{ $research->sumber_dana }}</strong></span>
                    @endif
                    @if ($research->jumlah_dana)
                        <span>Dana: <strong class="font-semibold text-ink/80 dark:text-slate-300">Rp {{ number_format((float) $research->jumlah_dana, 0, ',', '.') }}</strong></span>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif
