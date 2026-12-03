@extends('layouts.public')

@section('title', 'Daftar Dosen — Sistem Informasi')
@section('description', 'Cari dan jelajahi profil dosen Program Studi Sistem Informasi berdasarkan nama, NIDN, jabatan fungsional, dan bidang keahlian.')

@section('content')
    <section class="border-b-[3px] border-ink bg-pale">
        <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-5 sm:py-10 lg:px-7">
            <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[10px] font-bold uppercase tracking-wider text-ink/60 dark:text-slate-400 sm:text-[11px]" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-ink">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink">Dosen</span>
            </nav>

            <div class="mt-3 flex flex-wrap items-end justify-between gap-3 sm:mt-4 sm:gap-4">
                <div>
                    <h1 class="font-display text-[26px] uppercase leading-none tracking-tight sm:text-[34px] lg:text-[40px]">Daftar Dosen</h1>
                    <p class="mt-2 text-[12px] text-ink/60 dark:text-slate-400 sm:mt-3 sm:text-[13.5px]">
                        {{ number_format($lecturers->total(), 0, ',', '.') }} dosen ditemukan
                        @if ($keyword !== '')
                            untuk pencarian &ldquo;{{ $keyword }}&rdquo;
                        @endif
                    </p>
                </div>
                <a href="{{ route('prodi') }}"
                   class="border-2 border-ink bg-white px-3 py-2 text-[10px] font-bold uppercase tracking-wider shadow-hard-3 transition hover:bg-amber hover:text-onaccent sm:px-3.5 sm:py-2.5 sm:text-[10.5px]">
                    Profil Prodi
                </a>
            </div>
        </div>
    </section>

    <section class="py-6 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-5 lg:px-7">
            <form method="GET" action="{{ route('lecturers.index') }}"
                  class="border-[3px] border-ink bg-white p-3 shadow-hard-6 sm:p-4">
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-[1.6fr_1fr_1.2fr_1fr_auto]">
                    <label class="col-span-2 block lg:col-span-1">
                        <span class="mb-1 block text-[9px] font-bold uppercase tracking-[0.14em] text-ink/60 dark:text-slate-400 sm:mb-1.5 sm:text-[9.5px]">Cari dosen</span>
                        <span class="flex items-center gap-2 border-2 border-ink bg-white px-2.5 py-2 sm:px-3 sm:py-2.5">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input type="search" name="q" value="{{ $keyword }}"
                                   placeholder="Nama atau NIDN"
                                   class="w-full border-0 bg-transparent p-0 text-[12px] font-medium placeholder:text-ink/60 dark:placeholder:text-slate-500 focus:outline-none focus:ring-0 sm:text-[12.5px]">
                        </span>
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-[9px] font-bold uppercase tracking-[0.14em] text-ink/60 dark:text-slate-400 sm:mb-1.5 sm:text-[9.5px]">Jabatan</span>
                        <select name="jabatan"
                                class="w-full border-2 border-ink bg-white px-2 py-2 text-[11.5px] font-medium focus:outline-none sm:px-3 sm:py-2.5 sm:text-[12.5px]">
                            <option value="">Semua</option>
                            @foreach ($jabatanList as $jabatan)
                                <option value="{{ $jabatan }}" @selected(request('jabatan') === $jabatan)>{{ $jabatan }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-[9px] font-bold uppercase tracking-[0.14em] text-ink/60 dark:text-slate-400 sm:mb-1.5 sm:text-[9.5px]">Bidang</span>
                        <select name="bidang"
                                class="w-full border-2 border-ink bg-white px-2 py-2 text-[11.5px] font-medium focus:outline-none sm:px-3 sm:py-2.5 sm:text-[12.5px]">
                            <option value="">Semua</option>
                            @foreach ($bidangList as $bidang)
                                <option value="{{ $bidang }}" @selected(request('bidang') === $bidang)>{{ $bidang }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="mb-1 block text-[9px] font-bold uppercase tracking-[0.14em] text-ink/60 dark:text-slate-400 sm:mb-1.5 sm:text-[9.5px]">Urutkan</span>
                        <select name="sort"
                                class="w-full border-2 border-ink bg-white px-2 py-2 text-[11.5px] font-medium focus:outline-none sm:px-3 sm:py-2.5 sm:text-[12.5px]">
                            <option value="nama" @selected(request('sort', 'nama') === 'nama')>Nama A-Z</option>
                            <option value="publikasi" @selected(request('sort') === 'publikasi')>Publikasi terbanyak</option>
                        </select>
                    </label>

                    <div class="col-span-2 flex items-end gap-2 sm:col-span-1">
                        <button type="submit"
                                class="h-10 flex-1 border-2 border-ink bg-amber px-4 text-[10px] font-bold uppercase tracking-wider text-onaccent shadow-hard-3 transition active:translate-x-[3px] active:translate-y-[3px] active:shadow-none sm:h-[42px] sm:text-[10.5px] lg:flex-none">
                            Terapkan
                        </button>
                        @if (request()->hasAny(['q', 'jabatan', 'bidang', 'sort']))
                            <a href="{{ route('lecturers.index') }}"
                               class="grid h-10 place-items-center border-2 border-ink bg-white px-3 text-[10px] font-bold uppercase tracking-wider shadow-hard-3 transition hover:bg-pale sm:h-[42px] sm:text-[10.5px]">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mt-5 sm:mt-8">
                @if ($lecturers->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 sm:gap-3 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($lecturers as $lecturer)
                            <x-site.lecturer-card :lecturer="$lecturer" />
                        @endforeach
                    </div>

                    {{ $lecturers->links('components.site.pagination') }}
                @else
                    <x-site.empty-state
                        title="Dosen tidak ditemukan"
                        message="Coba ubah kata kunci atau hapus filter yang aktif." />

                    <div class="mt-6 text-center">
                        <a href="{{ route('lecturers.index') }}"
                           class="inline-flex border-2 border-ink bg-amber px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-onaccent shadow-hard-4">
                            Hapus semua filter
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
