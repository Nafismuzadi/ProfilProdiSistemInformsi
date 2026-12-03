@extends('layouts.public')

@section('title', 'Profil Dosen — Sistem Informasi')

@section('content')
    {{-- HERO --}}
    <section class="blueprint border-b-[3px] border-ink bg-teal text-onaccent">
        <div class="mx-auto grid max-w-[1200px] items-center gap-8 px-5 py-10 sm:py-14 lg:grid-cols-[1.15fr_.85fr] lg:gap-11 lg:px-7 lg:py-16">
            <div>
                <span class="inline-block border-2 border-ink bg-white px-2.5 py-1.5 text-[10.5px] font-bold uppercase tracking-[0.16em] text-ink shadow-hard-3">
                    Program Studi Sistem Informasi
                </span>

                <h1 class="mt-5 break-words font-display text-[30px] uppercase leading-[0.98] tracking-tight sm:text-[52px] lg:text-[56px]">
                    Mengenal
                    <span class="inline-block border-2 border-ink bg-amber px-2 shadow-hard-4 text-onaccent">Dosen</span>
                    Sistem Informasi
                </h1>

                <p class="mt-4 max-w-[480px] text-[14px] font-medium leading-relaxed sm:mt-5 sm:text-[15px]">
                    Jelajahi profil dosen, bidang keahlian, publikasi, dan penelitian yang dikembangkan
                    di Program Studi Sistem Informasi.
                </p>

                <div class="mt-6 flex flex-wrap gap-3 sm:mt-7 sm:gap-3.5">
                    <a href="{{ route('lecturers.index') }}"
                       class="inline-flex items-center gap-2 border-2 border-ink bg-amber px-4 py-3 text-[12px] font-bold uppercase tracking-wider text-onaccent shadow-hard-4 transition hover:-translate-x-px hover:-translate-y-px hover:shadow-hard-5 active:translate-x-1 active:translate-y-1 active:shadow-none">
                        Lihat Semua Dosen
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('prodi') }}"
                       class="inline-flex items-center gap-2 border-2 border-ink bg-white px-4 py-3 text-[12px] font-bold uppercase tracking-wider text-ink shadow-hard-4 transition hover:-translate-x-px hover:-translate-y-px hover:shadow-hard-5 active:translate-x-1 active:translate-y-1 active:shadow-none">
                        Profil Prodi
                    </a>
                </div>
            </div>

            {{-- Panel ilustrasi neo-brutalism --}}
            <div class="relative hidden aspect-[16/11] overflow-hidden border-[3px] border-ink bg-white text-ink shadow-hard-8 card-lift lg:block">
                <div class="absolute inset-0 blueprint" aria-hidden="true"></div>
                <img src="{{ asset('images/hero-dosen.svg') }}"
                     alt="Ilustrasi kartu profil dosen Program Studi Sistem Informasi"
                     width="880" height="605"
                     class="relative z-10 h-full w-full object-cover"
                     loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="border-b-[3px] border-ink bg-pale">
        <div class="mx-auto grid max-w-[1200px] grid-cols-2 gap-3 px-4 py-8 sm:gap-5 sm:px-5 sm:py-9 lg:grid-cols-4 lg:px-7">
            @php
                $statItems = [
                    ['label' => 'Total Dosen', 'value' => $stats['dosen'], 'line' => 'bg-teal', 'stroke' => 'stroke-teal', 'series' => $series['dosen']],
                    ['label' => 'Guru Besar', 'value' => $stats['guru_besar'], 'line' => 'bg-amber', 'stroke' => 'stroke-amber', 'series' => $series['guru_besar']],
                    ['label' => 'Publikasi', 'value' => $stats['publikasi'], 'line' => 'bg-cyanbright', 'stroke' => 'stroke-cyanbright', 'series' => $series['publikasi']],
                    ['label' => 'Penelitian', 'value' => $stats['penelitian'], 'line' => 'bg-pale2', 'stroke' => 'stroke-pale2', 'series' => $series['penelitian']],
                ];
            @endphp

            @foreach ($statItems as $item)
                <div class="border-[3px] border-ink bg-white p-3 shadow-hard-4 card-lift sm:p-5">
                    <div class="text-[9px] font-bold uppercase tracking-[0.12em] text-ink/60 dark:text-slate-400 sm:text-[10.5px]">{{ $item['label'] }}</div>
                    <div class="mt-1.5 font-display text-[26px] leading-none sm:mt-2 sm:text-[34px]">{{ number_format($item['value'], 0, ',', '.') }}</div>
                    <x-site.sparkline :values="$item['series']" :years="$years" :stroke="$item['stroke']" :unit="$item['label']" class="mt-2 sm:mt-3" />
                    <div class="mt-2 h-1.5 w-8 border-2 border-ink sm:mt-3 sm:w-10 {{ $item['line'] }}"></div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA JELAJAHI DOSEN --}}
    <section class="border-b-[3px] border-ink py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <div class="border-[3px] border-ink bg-amber p-5 text-onaccent shadow-hard-8 card-lift sm:p-6 lg:p-9">
                <div class="grid items-center gap-5 sm:gap-7 lg:grid-cols-[1.1fr_.9fr]">
                    <div>
                        <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[34px]">
                            Jelajahi Profil Dosen
                        </h2>
                        <p class="mt-3 max-w-[520px] text-[13.5px] leading-relaxed text-ink/75 dark:text-onaccent/80">
                            Cari dosen berdasarkan nama, bidang keahlian, atau jabatan fungsional.
                            Setiap profil memuat riwayat pendidikan, publikasi, penelitian, dan pengabdian.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <form action="{{ route('lecturers.index') }}" method="GET" class="flex flex-col sm:flex-row">
                            <label for="cta-cari" class="sr-only">Cari dosen</label>
                            <input id="cta-cari" type="search" name="q" placeholder="Nama dosen..."
                                   class="min-w-0 flex-1 border-[3px] border-ink bg-white px-3 py-3 text-[13px] font-medium text-ink placeholder:text-ink/60 dark:placeholder:text-slate-500 focus:outline-none">
                            <button type="submit"
                                    class="shrink-0 border-[3px] border-t-0 border-ink bg-contrast px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-teal transition active:translate-y-[2px] sm:border-l-0 sm:border-t-[3px]">
                                Cari
                            </button>
                        </form>

                        <a href="{{ route('lecturers.index') }}"
                           class="inline-flex items-center gap-1.5 border-[3px] border-ink bg-white px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-ink shadow-hard-4 transition hover:bg-teal hover:text-onaccent active:translate-x-[3px] active:translate-y-[3px] active:shadow-none">
                            Lihat semua dosen
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" aria-hidden="true">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PUBLIKASI TERBARU --}}
    <section class="border-b-[3px] border-ink bg-pale py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <div class="mb-5 sm:mb-7">
                <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[32px]">Publikasi Terbaru</h2>
                <p class="mt-2 max-w-[560px] text-[13.5px] text-ink/60 dark:text-slate-400">Karya ilmiah terbaru dari dosen program studi.</p>
            </div>

            @if ($publikasi->isNotEmpty())
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-3 [&>*:nth-child(n+3)]:hidden lg:[&>*:nth-child(n+3)]:block">
                    @foreach ($publikasi as $item)
                        <x-site.karya-card
                            :judul="$item->judul"
                            :badge="$item->indeks"
                            :tahun="$item->tahun"
                            :meta="$item->jurnal"
                            :lecturer="$item->lecturer"
                            accent="bg-teal" />
                    @endforeach
                </div>
            @else
                <x-site.empty-state title="Belum ada publikasi" message="Publikasi akan tampil di sini setelah ditambahkan melalui panel admin." />
            @endif
        </div>
    </section>

    {{-- PENELITIAN TERBARU --}}
    <section class="border-b-[3px] border-ink py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <div class="mb-5 sm:mb-7">
                <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[32px]">Penelitian Terbaru</h2>
                <p class="mt-2 max-w-[560px] text-[13.5px] text-ink/60 dark:text-slate-400">Penelitian yang sedang dan telah dijalankan dosen.</p>
            </div>

            @if ($penelitian->isNotEmpty())
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-3 [&>*:nth-child(n+3)]:hidden lg:[&>*:nth-child(n+3)]:block">
                    @foreach ($penelitian as $item)
                        <x-site.karya-card
                            :judul="$item->judul"
                            :badge="$item->skema"
                            :tahun="$item->tahun"
                            :meta="$item->sumber_dana"
                            :lecturer="$item->lecturer"
                            accent="bg-amber" />
                    @endforeach
                </div>
            @else
                <x-site.empty-state title="Belum ada penelitian" message="Penelitian akan tampil di sini setelah ditambahkan melalui panel admin." />
            @endif
        </div>
    </section>

    {{-- PENGABDIAN MASYARAKAT --}}
    <section class="border-b-[3px] border-ink bg-pale py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <div class="mb-5 sm:mb-7">
                <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[32px]">Pengabdian Masyarakat</h2>
                <p class="mt-2 max-w-[560px] text-[13.5px] text-ink/60 dark:text-slate-400">Kegiatan dosen bersama masyarakat.</p>
            </div>

            @if ($pengabdian->isNotEmpty())
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-3 [&>*:nth-child(n+3)]:hidden lg:[&>*:nth-child(n+3)]:block">
                    @foreach ($pengabdian as $item)
                        <x-site.karya-card
                            :judul="$item->judul"
                            :tahun="$item->tahun"
                            :meta="$item->lokasi"
                            :lecturer="$item->lecturer"
                            accent="bg-pale2" />
                    @endforeach
                </div>
            @else
                <x-site.empty-state title="Belum ada pengabdian" message="Kegiatan pengabdian akan tampil di sini setelah ditambahkan melalui panel admin." />
            @endif
        </div>
    </section>

    {{-- BIDANG KEAHLIAN --}}
    <section class="border-y-[3px] border-ink bg-pale py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <div class="mb-5 sm:mb-7">
                <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[32px]">Jelajahi Bidang Keahlian</h2>
                <p class="mt-2 max-w-[560px] text-[13.5px] text-ink/60 dark:text-slate-400">Klik salah satu bidang untuk melihat dosen di dalamnya.</p>
            </div>

            <div class="flex flex-wrap gap-2 sm:gap-3.5">
                @forelse ($bidang as $item)
                    <a href="{{ route('lecturers.index', ['bidang' => $item]) }}"
                       class="border-2 border-ink bg-white px-3 py-2 text-[11px] font-bold uppercase tracking-wide shadow-hard-4 transition hover:-translate-x-0.5 hover:-translate-y-0.5 hover:bg-teal hover:text-onaccent hover:shadow-hard-6 sm:px-4 sm:py-3 sm:text-[12.5px]">
                        {{ $item }}
                    </a>
                @empty
                    <p class="text-sm text-ink/60 dark:text-slate-400">Data bidang keahlian belum tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- TENTANG PRODI --}}
    <section class="py-10 sm:py-14 lg:py-16">
        <div class="mx-auto grid max-w-[1200px] items-center gap-6 px-4 sm:gap-9 sm:px-5 lg:grid-cols-[1.3fr_.7fr] lg:px-7">
            <div>
                <h2 class="font-display text-[24px] uppercase leading-tight tracking-tight sm:text-[30px] lg:text-[32px]">Tentang Program Studi</h2>
                <p class="mt-3 text-[13.5px] leading-relaxed text-ink/80 dark:text-slate-300 sm:mt-4 sm:text-[14.5px]">
                    Program Studi Sistem Informasi menyiapkan lulusan yang mampu merancang, membangun, dan mengelola
                    sistem informasi untuk mendukung kebutuhan organisasi dan masyarakat.
                </p>
                <p class="mt-3 text-[13.5px] leading-relaxed text-ink/80 dark:text-slate-300 sm:text-[14.5px]">
                    Dosen-dosen kami aktif dalam penelitian, publikasi ilmiah, dan pengabdian kepada masyarakat
                    di berbagai bidang teknologi informasi.
                </p>
                <a href="{{ route('prodi') }}"
                   class="mt-5 inline-flex items-center gap-2 border-2 border-ink bg-teal px-4 py-3 text-[12px] font-bold uppercase tracking-wider text-onaccent shadow-hard-4 transition active:translate-x-1 active:translate-y-1 active:shadow-none sm:mt-6">
                    Selengkapnya
                </a>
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
@endsection
