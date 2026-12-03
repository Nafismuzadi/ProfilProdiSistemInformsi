@if ($lecturer->awards->isEmpty())
    <x-site.empty-state title="Belum ada penghargaan" message="Data penghargaan dosen belum diisi." />
@else
    <div class="space-y-4">
        @foreach ($lecturer->awards as $award)
            <article class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="border-2 border-ink bg-amber px-2 py-1 text-[10px] font-bold text-onaccent">{{ $award->tahun ?: '—' }}</span>
                    @if ($award->tingkat)
                        <span class="border-2 border-ink bg-pale2 px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-ink">
                            {{ $award->tingkat }}
                        </span>
                    @endif
                </div>

                <h3 class="mt-3 text-[13.5px] font-bold leading-snug">{{ $award->nama }}</h3>

                @if ($award->pemberi)
                    <p class="mt-1.5 text-[11.5px] text-ink/60 dark:text-slate-400">{{ $award->pemberi }}</p>
                @endif
            </article>
        @endforeach
    </div>
@endif
