@props(['lecturer'])

@php
    $badgeClass = match ($lecturer->jabatan_fungsional) {
        'Guru Besar' => 'bg-amber text-onaccent',
        'Lektor Kepala' => 'bg-teal text-onaccent',
        'Lektor' => 'bg-pale2 text-ink',
        default => 'bg-white text-ink',
    };
@endphp

<article class="group flex h-full flex-col border-[2px] border-ink bg-white hard-shadow-sm card-lift">
    <a href="{{ route('lecturers.show', $lecturer->slug) }}" class="flex h-full flex-col">
        <x-site.lecturer-photo :lecturer="$lecturer" />

        <div class="flex flex-1 flex-col p-1.5 sm:p-2">
            <h3 class="break-words text-[10px] font-bold leading-snug sm:text-[11px]">{{ $lecturer->nama_lengkap }}</h3>
            <p class="mt-0.5 line-clamp-1 text-[8.5px] font-medium text-ink/60 dark:text-slate-400 sm:text-[9px]">
                {{ $lecturer->bidang_keahlian ?: 'Dosen' }}
            </p>

            <div class="mt-1 flex flex-wrap gap-0.5 sm:mt-1.5">
                <span class="border-2 border-ink px-1 py-0.5 text-[7px] font-bold uppercase tracking-wider sm:text-[7.5px] {{ $badgeClass }}">
                    {{ $lecturer->jabatan_fungsional ?: 'Dosen' }}
                </span>
                <span class="border-2 border-ink bg-white px-1 py-0.5 text-[7px] font-bold uppercase tracking-wider text-ink sm:text-[7.5px]">
                    {{ $lecturer->pendidikan_terakhir ?: 'S2' }}
                </span>
            </div>
        </div>
    </a>
</article>
