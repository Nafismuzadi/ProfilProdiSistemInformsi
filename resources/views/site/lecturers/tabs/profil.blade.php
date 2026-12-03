@php
    $details = array_filter([
        ['label' => 'Jabatan Fungsional', 'value' => $lecturer->jabatan_fungsional],
        ['label' => 'Pendidikan Terakhir', 'value' => $lecturer->pendidikan_terakhir],
        ['label' => 'Bidang Keahlian', 'value' => $lecturer->bidang_keahlian],
        ['label' => 'Status', 'value' => ucfirst($lecturer->status)],
        ['label' => 'Tanggal Bergabung', 'value' => $lecturer->tanggal_bergabung?->translatedFormat('d F Y')],
    ], fn ($item) => filled($item['value']));
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($details as $item)
        <div class="border-[3px] border-ink bg-white p-4 shadow-hard-4">
            <p class="text-[9.5px] font-bold uppercase tracking-[0.13em] text-ink/60 dark:text-slate-400">{{ $item['label'] }}</p>
            <p class="mt-1.5 text-[13.5px] font-bold">{{ $item['value'] }}</p>
        </div>
    @endforeach
</div>

<div class="mt-5 border-[3px] border-ink bg-pale p-5 shadow-hard-4">
    <h3 class="font-display text-xs uppercase tracking-[0.1em]">Ringkasan Akademik</h3>
    <div class="mt-4 grid grid-cols-3 gap-3">
        <div class="border-2 border-ink bg-white p-3 text-center">
            <div class="font-display text-2xl">{{ $lecturer->publications->count() }}</div>
            <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400">Publikasi</div>
        </div>
        <div class="border-2 border-ink bg-white p-3 text-center">
            <div class="font-display text-2xl">{{ $lecturer->researches->count() }}</div>
            <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400">Penelitian</div>
        </div>
        <div class="border-2 border-ink bg-white p-3 text-center">
            <div class="font-display text-2xl">{{ $lecturer->courses->count() }}</div>
            <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400">Mata Kuliah</div>
        </div>
    </div>

    @if ($lecturer->scholar_citations !== null || $lecturer->scholar_h_index !== null)
        <div class="mt-3 grid grid-cols-3 gap-3">
            <div class="border-2 border-ink bg-amber p-3 text-center">
                <div class="font-display text-2xl">{{ number_format($lecturer->scholar_citations ?? 0, 0, ',', '.') }}</div>
                <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-onaccent">Sitasi</div>
            </div>
            <div class="border-2 border-ink bg-amber p-3 text-center">
                <div class="font-display text-2xl">{{ $lecturer->scholar_h_index ?? 0 }}</div>
                <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-onaccent">h-index</div>
            </div>
            <div class="border-2 border-ink bg-amber p-3 text-center">
                <div class="font-display text-2xl">{{ $lecturer->scholar_i10_index ?? 0 }}</div>
                <div class="mt-1 text-[9px] font-bold uppercase tracking-wider text-onaccent">i10-index</div>
            </div>
        </div>

        @if ($lecturer->scholar_synced_at)
            <p class="mt-2 text-[9px] text-ink/50 dark:text-slate-500">
                Data Google Scholar per {{ $lecturer->scholar_synced_at->translatedFormat('d M Y') }}
            </p>
        @endif
    @endif
</div>

@if ($lecturer->educations->isNotEmpty())
    <div class="mt-5 flex flex-wrap items-center gap-2">
        <span class="text-[9.5px] font-bold uppercase tracking-[0.13em] text-ink/60 dark:text-slate-400">Riwayat Pendidikan:</span>
        @foreach ($lecturer->educations as $education)
            <span class="border-2 border-ink bg-white px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider">
                {{ $education->jenjang }} {{ $education->institusi }}
            </span>
        @endforeach
    </div>
@endif
