@if ($lecturer->certifications->isEmpty())
    <x-site.empty-state title="Belum ada sertifikasi" message="Data sertifikasi profesional dosen belum diisi." />
@else
    <div class="space-y-4">
        @foreach ($lecturer->certifications as $certification)
            <article class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="border-2 border-ink bg-teal px-2 py-1 text-[10px] font-bold text-onaccent">{{ $certification->tahun ?: '—' }}</span>
                    @if ($certification->nomor)
                        <span class="border-2 border-ink bg-white px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400">
                            No. {{ $certification->nomor }}
                        </span>
                    @endif
                </div>

                <h3 class="mt-3 text-[13.5px] font-bold leading-snug">{{ $certification->nama }}</h3>

                @if ($certification->penerbit)
                    <p class="mt-1.5 text-[11.5px] text-ink/60 dark:text-slate-400">{{ $certification->penerbit }}</p>
                @endif
            </article>
        @endforeach
    </div>
@endif
