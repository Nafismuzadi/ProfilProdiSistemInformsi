@extends('layouts.public')

@section('title', $lecturer->nama_lengkap.' — Sistem Informasi')
@section('description', 'Profil '.$lecturer->nama_lengkap.', '.$lecturer->jabatan_fungsional.', bidang '.$lecturer->bidang_keahlian.' di Program Studi Sistem Informasi.')

@section('content')
    @php
        $jabatanBadge = match ($lecturer->jabatan_fungsional) {
            'Guru Besar' => 'bg-amber text-onaccent',
            'Lektor Kepala' => 'bg-teal text-onaccent',
            'Lektor' => 'bg-pale2 text-ink',
            default => 'bg-white text-ink',
        };

        $externalLinks = array_filter([
            'Google Scholar' => $lecturer->scholar_url,
            'Scopus' => $lecturer->scopus_id ? 'https://www.scopus.com/authid/detail.uri?authorId='.$lecturer->scopus_id : null,
            'SINTA' => $lecturer->sinta_id ? 'https://sinta.kemdikbud.go.id/authors/profile/'.$lecturer->sinta_id : null,
            'ORCID' => $lecturer->orcid_id ? 'https://orcid.org/'.$lecturer->orcid_id : null,
            'LinkedIn' => $lecturer->linkedin_url,
        ]);
    @endphp

    <div class="mx-auto max-w-[1200px] px-5 pt-7 lg:px-7">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('lecturers.index') }}" class="hover:text-ink">Dosen</a>
            <span aria-hidden="true">/</span>
            <span class="min-w-0 break-words text-ink">{{ $lecturer->nama }}</span>
        </nav>
    </div>

    <section class="py-8 lg:py-10">
        <div class="mx-auto grid max-w-[1200px] items-start gap-8 px-5 lg:grid-cols-[320px_1fr] lg:px-7">
            {{-- KARTU IDENTITAS --}}
            <aside class="lg:sticky lg:top-24">
                <div class="border-[3px] border-ink bg-white hard-shadow">
                    <x-site.lecturer-photo :lecturer="$lecturer" />

                    <div class="p-5">
                        <h1 class="text-[16px] font-bold leading-snug">{{ $lecturer->nama_lengkap }}</h1>

                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <span class="border-2 border-ink px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider {{ $jabatanBadge }}">
                                {{ $lecturer->jabatan_fungsional ?: 'Dosen' }}
                            </span>
                            <span class="border-2 border-ink px-2 py-1 text-[9.5px] font-bold uppercase tracking-wider text-onaccent {{ $lecturer->status === 'aktif' ? 'bg-teal' : 'bg-amber' }}">
                                {{ ucfirst($lecturer->status) }}
                            </span>
                        </div>

                        <dl class="mt-5 space-y-2.5 text-[12px]">
                            <div>
                                <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-ink/60 dark:text-slate-400">NIDN</dt>
                                <dd class="mt-0.5 font-semibold">{{ $lecturer->nidn }}</dd>
                            </div>
                            @if ($lecturer->bidang_keahlian)
                                <div>
                                    <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-ink/60 dark:text-slate-400">Bidang Keahlian</dt>
                                    <dd class="mt-0.5 font-semibold">{{ $lecturer->bidang_keahlian }}</dd>
                                </div>
                            @endif
                            @if ($lecturer->email_kampus)
                                <div>
                                    <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-ink/60 dark:text-slate-400">Email</dt>
                                    <dd class="mt-0.5">
                                        <a href="mailto:{{ $lecturer->email_kampus }}" class="break-all font-semibold underline decoration-2 underline-offset-2 hover:text-teal">
                                            {{ $lecturer->email_kampus }}
                                        </a>
                                    </dd>
                                </div>
                            @endif
                            @if ($lecturer->tanggal_bergabung)
                                <div>
                                    <dt class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-ink/60 dark:text-slate-400">Bergabung</dt>
                                    <dd class="mt-0.5 font-semibold">{{ $lecturer->tanggal_bergabung->translatedFormat('F Y') }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($lecturer->cvUrl())
                            <a href="{{ $lecturer->cvUrl() }}" target="_blank" rel="noopener"
                               class="mt-5 flex items-center justify-center gap-2 border-2 border-ink bg-amber px-3 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-onaccent shadow-hard-3 transition active:translate-x-[3px] active:translate-y-[3px] active:shadow-none">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>
                                </svg>
                                Unduh CV
                            </a>
                        @endif

                        @if ($externalLinks)
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach ($externalLinks as $label => $url)
                                    <a href="{{ $url }}" target="_blank" rel="noopener"
                                       class="border-2 border-ink bg-white px-2 py-1 text-[9px] font-bold uppercase tracking-wider transition hover:bg-teal hover:text-onaccent">
                                        {{ $label }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- KONTEN --}}
            <div class="min-w-0">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-ink/60 dark:text-slate-400">Profil Dosen</p>
                        <h2 class="mt-1 font-display text-[26px] uppercase leading-tight tracking-tight">
                            {{ $lecturer->nama }}
                        </h2>
                    </div>
                    <span class="border-2 border-ink bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider">
                        {{ $lecturer->pendidikan_terakhir ?: 'S2' }}
                    </span>
                </div>

                <p class="mt-4 max-w-3xl text-[14px] leading-relaxed text-ink/80 dark:text-slate-300">
                    {{ $lecturer->bio ?: 'Dosen Program Studi Sistem Informasi yang aktif dalam pendidikan, penelitian, dan pengabdian kepada masyarakat.' }}
                </p>

                <nav class="mt-7 flex flex-wrap gap-1.5 border-b-[3px] border-ink pb-3" aria-label="Bagian profil dosen">
                    @foreach ($tabs as $key => $label)
                        <a href="{{ route('lecturers.show', ['slug' => $lecturer->slug, 'tab' => $key]) }}"
                           @class([
                               'border-2 px-3 py-2 text-[10px] font-bold uppercase tracking-wider transition',
                               'border-ink bg-contrast text-teal shadow-[3px_3px_0_#FFB300]' => $tab === $key,
                               'border-transparent hover:border-ink hover:bg-pale' => $tab !== $key,
                           ])
                           @if ($tab === $key) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-7">
                    @include('site.lecturers.tabs.'.$tab, ['lecturer' => $lecturer])
                </div>
            </div>
        </div>
    </section>
@endsection
