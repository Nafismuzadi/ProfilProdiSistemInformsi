@php
    $prodiName = \App\Models\SiteSetting::value('prodi_name', 'Sistem Informasi');
    $fakultas = \App\Models\SiteSetting::value('fakultas', 'Fakultas Teknik');
    $universitas = \App\Models\SiteSetting::value('universitas', 'Universitas Trunojoyo Madura');
    $alamat = \App\Models\SiteSetting::value('alamat', 'Jl. Raya Telang PO BOX 02, Kamal, Bangkalan');
    $email = \App\Models\SiteSetting::value('email', 'si@trunojoyo.ac.id');
    $telepon = \App\Models\SiteSetting::value('telepon', '+62 812-3100-0095');
@endphp

<footer class="border-t-[3px] border-ink bg-contrast text-oncontrast">
    <div class="mx-auto grid max-w-[1200px] grid-cols-2 gap-x-5 gap-y-7 px-4 py-9 sm:gap-9 sm:px-5 sm:py-12 md:grid-cols-[1.4fr_1fr_1fr] lg:px-7">
        <div class="col-span-2 md:col-span-1">
            <h2 class="font-display text-[11px] uppercase tracking-[0.08em] text-teal sm:text-xs">{{ $prodiName }}</h2>
            <p class="mt-3 text-[12.5px] leading-relaxed text-muted sm:mt-4 sm:text-[13px]">
                Website profil dosen {{ $prodiName }}, {{ $fakultas }}, {{ $universitas }}.
                Informasi mengenai dosen, publikasi, penelitian, dan pengabdian kepada masyarakat.
            </p>
        </div>

        <div>
            <h2 class="font-display text-[11px] uppercase tracking-[0.08em] text-teal sm:text-xs">Tautan</h2>
            <ul class="mt-3 flex flex-col gap-2 text-[12.5px] text-muted sm:mt-4 sm:gap-2.5 sm:text-[13px]">
                <li><a class="transition hover:text-amber" href="{{ route('home') }}">Beranda</a></li>
                <li><a class="transition hover:text-amber" href="{{ route('lecturers.index') }}">Daftar Dosen</a></li>
                <li><a class="transition hover:text-amber" href="{{ route('prodi') }}">Profil Prodi</a></li>
            </ul>
        </div>

        <div>
            <h2 class="font-display text-[11px] uppercase tracking-[0.08em] text-teal sm:text-xs">Kontak</h2>
            <ul class="mt-3 flex flex-col gap-2 text-[12.5px] text-muted sm:mt-4 sm:gap-2.5 sm:text-[13px]">
                <li>{{ $alamat }}</li>
                <li><a class="break-all transition hover:text-amber" href="mailto:{{ $email }}">{{ $email }}</a></li>
                <li>{{ $telepon }}</li>
            </ul>
        </div>
    </div>

    <div class="border-t-2 border-ink/15">
        <div class="mx-auto flex max-w-[1200px] flex-col items-start gap-2 px-4 py-3.5 text-[11px] text-muted sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-3 sm:px-5 sm:py-4 sm:text-[11.5px] lg:px-7">
            <span>&copy; {{ now()->year }} {{ $prodiName }} — {{ $universitas }}</span>
        </div>
    </div>
</footer>
