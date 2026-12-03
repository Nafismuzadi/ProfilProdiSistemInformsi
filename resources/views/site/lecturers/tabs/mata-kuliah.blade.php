@if ($lecturer->courses->isEmpty())
    <x-site.empty-state title="Belum ada mata kuliah" message="Data mata kuliah yang diampu belum diisi." />
@else
    <div class="overflow-x-auto border-[3px] border-ink bg-white shadow-hard-4">
        <table class="w-full min-w-[520px] border-collapse text-[12.5px]">
            <thead>
                <tr class="bg-contrast text-left text-[9.5px] uppercase tracking-[0.1em] text-oncontrast">
                    <th class="px-3 py-3 font-bold sm:px-4">Kode</th>
                    <th class="px-3 py-3 font-bold sm:px-4">Mata Kuliah</th>
                    <th class="px-3 py-3 font-bold sm:px-4">SKS</th>
                    <th class="px-3 py-3 font-bold sm:px-4">Semester</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lecturer->courses as $course)
                    <tr class="border-t-2 border-ink/25 transition hover:bg-pale">
                        <td class="px-3 py-3 font-mono text-[11.5px] font-semibold sm:px-4">{{ $course->kode ?: '—' }}</td>
                        <td class="px-3 py-3 font-semibold sm:px-4">{{ $course->nama }}</td>
                        <td class="px-3 py-3 sm:px-4">{{ $course->sks }}</td>
                        <td class="px-3 py-3 text-ink/60 dark:text-slate-400 sm:px-4">
                            {{ $course->semester ?: '—' }}
                            @if ($course->tahun_ajaran)
                                &middot; {{ $course->tahun_ajaran }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
