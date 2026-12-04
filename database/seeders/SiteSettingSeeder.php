<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'prodi_name' => 'Sistem Informasi',
            'fakultas' => 'Fakultas Teknik',
            'universitas' => 'Universitas Trunojoyo Madura',
            'alamat' => 'Gedung RKB F, Fakultas Teknik, Jl. Raya Telang PO BOX 02, Kamal, Bangkalan',
            'email' => 'si@trunojoyo.ac.id',
            'telepon' => '+62 812-3100-0095',
            'akreditasi' => 'Baik Sekali',
            'tahun_berdiri' => '2016',
            'visi' => 'Pada tahun 2030 menjadi program studi Sistem Informasi dengan lulusan yang unggul dan berdaya saing dalam bidang bisnis cerdas berbasis potensi Madura.',
            'misi' => implode("\n", [
                'Menyelenggarakan pendidikan yang berkualitas dan inovatif yang dapat menghasilkan sumber daya manusia dalam bidang Sistem Informasi yang profesional dan beretika.',
                'Menyelenggarakan penelitian dan pengabdian masyarakat di bidang Bisnis Cerdas berbasis potensi Madura.',
                'Meningkatkan kerja sama dengan lembaga pemerintahan, swasta, industri, lembaga pendidikan, pondok pesantren, serta usaha mikro kecil dan menengah (UMKM).',
            ]),
            'sejarah' => 'Program Studi S-1 Sistem Informasi Universitas Trunojoyo Madura berdiri pada tahun 2016 berdasarkan SK Menteri No. 78/KPT/I/2016 tanggal 2 Maret 2016. Sebelumnya, di UTM terdapat program studi D-3 Manajemen Informatika. S-1 Sistem Informasi didirikan untuk menjawab kebutuhan menghubungkan bisnis dengan teknologi informasi, dengan fokus pada pengintegrasian solusi berbasis teknologi informasi dan proses bisnis untuk memenuhi kebutuhan informasi manajemen organisasi.',
            'sambutan' => 'Selamat datang di website profil dosen Program Studi Sistem Informasi, Fakultas Teknik, Universitas Trunojoyo Madura. Website ini kami hadirkan sebagai sarana untuk mengenal lebih dekat para dosen, bidang keahlian, serta karya akademik yang mereka kembangkan. Program studi kami berfokus pada bisnis cerdas berbasis potensi Madura, dan kami berharap informasi ini bermanfaat bagi mahasiswa, mitra, dan masyarakat luas.',
            'kaprodi_nama' => 'Doni Abdul Fatah, S.Kom., M.Kom.',
        ];

        foreach ($settings as $key => $value) {
            // firstOrCreate: nilai yang sudah diedit lewat admin tidak ditimpa
            // saat seeder dijalankan ulang (mis. saat deploy).
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
