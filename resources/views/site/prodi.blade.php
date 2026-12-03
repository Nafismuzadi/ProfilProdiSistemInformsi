@extends('layouts.public')

@section('title', 'Profil Program Studi — Sistem Informasi')
@section('description', 'Visi, misi, sejarah, sambutan koordinator prodi, dan informasi Program Studi Sistem Informasi.')

@section('content')
    @php
        $prodiName = $settings['prodi_name'] ?? 'Sistem Informasi';
        $fakultas = $settings['fakultas'] ?? 'Fakultas Teknik';
        $universitas = $settings['universitas'] ?? 'Universitas Trunojoyo Madura';
        $visi = $settings['visi'] ?? '';
        $misi = preg_split('/\r\n|\r|\n/', $settings['misi'] ?? '') ?: [];
        $misi = array_values(array_filter(array_map('trim', $misi)));
        $sejarah = $settings['sejarah'] ?? '';
        $sambutan = $settings['sambutan'] ?? '';
        $kaprodi = $settings['kaprodi_nama'] ?? '';
        $akreditasi = $settings['akreditasi'] ?? '—';
        $tahunBerdiri = $settings['tahun_berdiri'] ?? '—';
        $alamat = $settings['alamat'] ?? '';
        $email = $settings['email'] ?? '';
        $telepon = $settings['telepon'] ?? '';
    @endphp

    {{-- HERO --}}
    <section class="blueprint border-b-[3px] border-ink bg-teal text-onaccent">
        <div class="mx-auto grid max-w-[1200px] items-center gap-8 px-4 py-8 sm:px-5 sm:py-12 lg:grid-cols-[1.15fr_.85fr] lg:gap-11 lg:px-7 lg:py-14">
            <div>
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] font-bold uppercase tracking-wider text-onaccent/70 sm:text-[11px]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-onaccent">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-onaccent">Profil Prodi</span>
            </nav>

            <h1 class="mt-4 max-w-3xl break-words font-display text-[26px] uppercase leading-[1] tracking-tight sm:mt-5 sm:text-[36px] lg:text-[46px]">
                {{ $prodiName }}
            </h1>
            <p class="mt-3 max-w-2xl text-[13px] font-medium leading-relaxed sm:mt-4 sm:text-[14.5px]">
                {{ $fakultas }}, {{ $universitas }}. Mengembangkan pendidikan, penelitian, dan pengabdian
                di bidang sistem informasi dan teknologi terkait.
            </p>

            <div class="mt-6 grid max-w-2xl grid-cols-2 gap-2.5 sm:mt-8 sm:grid-cols-4 sm:gap-3">
                @php
                    $quickStats = [
                        ['label' => 'Dosen', 'value' => $stats['dosen']],
                        ['label' => 'Guru Besar', 'value' => $stats['guru_besar']],
                        ['label' => 'Bidang', 'value' => $stats['bidang']],
                        ['label' => 'Akreditasi', 'value' => $akreditasi],
                    ];
                @endphp

                @foreach ($quickStats as $item)
                    <div class="border-2 border-ink bg-white p-2.5 text-ink shadow-hard-3 card-lift sm:p-3">
                        <div class="font-display text-lg leading-none sm:text-xl">{{ $item['value'] }}</div>
                        <div class="mt-1 text-[8.5px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400 sm:text-[9px]">{{ $item['label'] }}</div>
                    </div>
                @endforeach
            </div>
            </div>

            {{-- Panel ilustrasi kurikulum neo-brutalism --}}
            <div class="relative hidden aspect-[16/11] overflow-hidden border-[3px] border-ink bg-pale text-ink shadow-hard-8 card-lift lg:block">
                <div class="absolute inset-0 grid-tile" aria-hidden="true"></div>
                <img src="{{ asset('images/kurikulum.svg') }}"
                     alt="Ilustrasi kurikulum 8 semester Program Studi Sistem Informasi"
                     width="880" height="605"
                     class="relative z-10 h-full w-full object-cover"
                     loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    <section class="py-12 lg:py-14">
        <div class="mx-auto max-w-[1200px] space-y-6 px-4 sm:space-y-10 sm:px-5 lg:px-7">
            {{-- VISI MISI --}}
            <div class="grid gap-4 sm:gap-5 lg:grid-cols-2">
                <div class="border-[3px] border-ink bg-white p-4 shadow-hard-6 card-lift sm:p-6">
                    <div class="inline-block border-2 border-ink bg-amber px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-onaccent">
                        Visi
                    </div>
                    <p class="mt-3 text-[13px] leading-relaxed text-ink/80 dark:text-slate-300 sm:mt-4 sm:text-[14.5px]">
                        {{ $visi ?: 'Visi program studi belum diisi.' }}
                    </p>
                </div>

                <div class="border-[3px] border-ink bg-white p-4 shadow-hard-6 card-lift sm:p-6">
                    <div class="inline-block border-2 border-ink bg-teal px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-onaccent">
                        Misi
                    </div>
                    @if ($misi)
                        <ol class="mt-3 space-y-2.5 sm:mt-4 sm:space-y-3">
                            @foreach ($misi as $item)
                                <li class="flex gap-2.5 text-[12.5px] leading-relaxed text-ink/80 dark:text-slate-300 sm:gap-3 sm:text-[13.5px]">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center border-2 border-ink bg-pale2 text-[9px] font-bold text-ink sm:h-6 sm:w-6 sm:text-[10px]">
                                        {{ $loop->iteration }}
                                    </span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-3 text-[13px] text-ink/60 dark:text-slate-400 sm:mt-4 sm:text-sm">Misi program studi belum diisi.</p>
                    @endif
                </div>
            </div>

            {{-- SEJARAH --}}
            <div class="border-[3px] border-ink bg-white p-4 shadow-hard-6 card-lift sm:p-6">
                <h2 class="font-display text-[20px] uppercase tracking-tight sm:text-[24px]">Sejarah Singkat</h2>
                <p class="mt-3 text-[13px] leading-relaxed text-ink/80 dark:text-slate-300 sm:mt-4 sm:text-[14px]">
                    {{ $sejarah ?: 'Sejarah program studi belum diisi.' }}
                </p>
            </div>

            {{-- SAMBUTAN --}}
            <div class="grid items-start gap-4 sm:gap-5 lg:grid-cols-[.7fr_1.3fr]">
                <div class="border-[3px] border-ink bg-pale p-5 shadow-hard-6 card-lift sm:p-6">
                    <div class="flex items-center gap-4">
                        <div class="grid h-16 w-16 shrink-0 place-items-center border-[3px] border-ink bg-white font-display text-2xl shadow-hard-4 sm:h-20 sm:w-20 sm:text-3xl">
                            {{ $kaprodi ? mb_substr($kaprodi, 0, 2) : 'KP' }}
                        </div>
                        <div class="min-w-0">
                            <span class="inline-block border-2 border-ink bg-amber px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-onaccent">
                                Koordinator Prodi
                            </span>
                            <p class="mt-2 break-words text-[14px] font-bold leading-snug sm:text-[15px]">{{ $kaprodi ?: '—' }}</p>
                        </div>
                    </div>

                    <dl class="mt-5 space-y-2 border-t-2 border-ink/20 pt-4 text-[12px]">
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Program Studi</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $prodiName }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-3">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Fakultas</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $fakultas }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="border-[3px] border-ink bg-white p-4 shadow-hard-6 card-lift sm:p-6">
                    <h2 class="font-display text-[20px] uppercase tracking-tight sm:text-[24px]">Sambutan Koordinator Prodi</h2>
                    <p class="mt-3 text-[13px] leading-relaxed text-ink/80 dark:text-slate-300 sm:mt-4 sm:text-[14px]">
                        {{ $sambutan ?: 'Sambutan belum diisi.' }}
                    </p>
                </div>
            </div>

            {{-- INFORMASI & KONTAK --}}
            <div class="grid gap-4 sm:gap-5 lg:grid-cols-2">
                <div class="border-[3px] border-ink bg-white p-4 shadow-hard-6 card-lift sm:p-6">
                    <h2 class="font-display text-[20px] uppercase tracking-tight sm:text-[24px]">Informasi Program Studi</h2>
                    <dl class="mt-3 space-y-2.5 text-[12.5px] sm:mt-4 sm:space-y-3 sm:text-[13px]">
                        <div class="flex items-baseline justify-between gap-4 border-b-2 border-ink/25 pb-2">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Nama Program Studi</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $prodiName }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4 border-b-2 border-ink/25 pb-2">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Fakultas</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $fakultas }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4 border-b-2 border-ink/25 pb-2">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Tahun Berdiri</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $tahunBerdiri }}</dd>
                        </div>
                        <div class="flex items-baseline justify-between gap-4">
                            <dt class="shrink-0 font-semibold text-ink/55 dark:text-slate-400">Akreditasi</dt>
                            <dd class="min-w-0 break-words text-right font-bold">{{ $akreditasi }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="border-[3px] border-ink bg-contrast p-4 text-oncontrast shadow-[6px_6px_0_#FFB300] sm:p-6">
                    <h2 class="font-display text-[20px] uppercase tracking-tight text-teal sm:text-[24px]">Kontak</h2>
                    <ul class="mt-3 space-y-2.5 text-[12.5px] text-muted sm:mt-4 sm:space-y-3 sm:text-[13px]">
                        <li class="flex flex-col gap-0.5 sm:flex-row sm:gap-3">
                            <span class="shrink-0 font-bold text-oncontrast">Alamat</span>
                            <span class="min-w-0 break-words">{{ $alamat ?: '—' }}</span>
                        </li>
                        <li class="flex flex-col gap-0.5 sm:flex-row sm:gap-3">
                            <span class="shrink-0 font-bold text-oncontrast">Email</span>
                            <a href="mailto:{{ $email }}" class="min-w-0 break-all underline decoration-2 underline-offset-2 hover:text-amber">{{ $email ?: '—' }}</a>
                        </li>
                        <li class="flex flex-col gap-0.5 sm:flex-row sm:gap-3">
                            <span class="shrink-0 font-bold text-oncontrast">Telepon</span>
                            <span class="min-w-0 break-words">{{ $telepon ?: '—' }}</span>
                        </li>
                    </ul>

                    <a href="{{ route('lecturers.index') }}"
                       class="mt-5 inline-flex items-center gap-2 border-2 border-teal bg-transparent px-4 py-2.5 text-[10.5px] font-bold uppercase tracking-wider text-teal transition hover:bg-teal hover:text-onaccent sm:mt-6">
                        Lihat Daftar Dosen
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
