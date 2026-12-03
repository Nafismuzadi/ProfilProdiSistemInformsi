@if ($lecturer->educations->isEmpty())
    <x-site.empty-state title="Belum ada data pendidikan" message="Riwayat pendidikan dosen belum diisi." />
@else
    <ol class="relative ml-2 space-y-7 border-l-[3px] border-ink/15">
        @foreach ($lecturer->educations as $education)
            <li class="relative pl-7">
                <span class="absolute -left-[10px] top-1 h-[17px] w-[17px] border-[3px] border-ink {{ $loop->first ? 'bg-amber' : 'bg-pale2' }}"></span>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="border-2 border-ink bg-contrast px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-teal">
                        {{ $education->jenjang }}
                    </span>
                    <span class="text-[11px] font-semibold text-ink/60 dark:text-slate-400">
                        {{ $education->tahun_mulai }}@if ($education->tahun_selesai) &ndash; {{ $education->tahun_selesai }}@endif
                    </span>
                </div>

                <h3 class="mt-2 text-[14px] font-bold">{{ $education->institusi }}</h3>
                <p class="mt-1 text-[12.5px] text-ink/60 dark:text-slate-400">
                    {{ $education->jurusan ?: '—' }}
                    @if ($education->gelar)
                        &middot; {{ $education->gelar }}
                    @endif
                </p>
            </li>
        @endforeach
    </ol>
@endif
