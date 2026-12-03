@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan — Sistem Informasi')

@section('content')
    <section class="blueprint border-b-[3px] border-ink bg-pale">
        <div class="mx-auto flex max-w-[1200px] flex-col items-center px-5 py-20 text-center lg:px-7 lg:py-24">
            <div class="border-[3px] border-ink bg-contrast px-5 py-3 font-display text-[64px] leading-none text-teal shadow-[8px_8px_0_#FFB300]">
                404
            </div>

            <h1 class="mt-8 font-display text-[32px] uppercase leading-tight tracking-tight lg:text-[40px]">
                Halaman Tidak Ditemukan
            </h1>
            <p class="mt-3 max-w-lg text-[14px] leading-relaxed text-ink/70 dark:text-slate-300">
                Halaman yang Anda cari mungkin sudah dipindahkan atau alamatnya salah.
                Silakan kembali ke beranda atau jelajahi daftar dosen.
            </p>

            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}"
                   class="border-2 border-ink bg-amber px-4 py-3 text-[11px] font-bold uppercase tracking-wider text-onaccent shadow-hard-4 transition active:translate-x-1 active:translate-y-1 active:shadow-none">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('lecturers.index') }}"
                   class="border-2 border-ink bg-white px-4 py-3 text-[11px] font-bold uppercase tracking-wider shadow-hard-4 transition active:translate-x-1 active:translate-y-1 active:shadow-none">
                    Lihat Daftar Dosen
                </a>
            </div>
        </div>
    </section>
@endsection
