<?php

namespace App\Support;

class AcademicOptions
{
    /**
     * @return array<string, string>
     */
    public static function gelarDepan(): array
    {
        return [
            '' => 'Tanpa gelar',
            'Dr.' => 'Dr.',
            'Drs.' => 'Drs.',
            'Prof.' => 'Prof.',
            'Prof. Dr.' => 'Prof. Dr.',
            'Ir.' => 'Ir.',
            'Dr. Ir.' => 'Dr. Ir.',
            'Prof. Dr. Ir.' => 'Prof. Dr. Ir.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function gelarBelakang(): array
    {
        return [
            '' => 'Tanpa gelar',
            'S.Kom.' => 'S.Kom.',
            'S.T.' => 'S.T.',
            'S.Si.' => 'S.Si.',
            'M.Kom.' => 'M.Kom.',
            'M.T.' => 'M.T.',
            'M.Sc.' => 'M.Sc.',
            'M.M.' => 'M.M.',
            'M.Si.' => 'M.Si.',
            'M.Pd.' => 'M.Pd.',
            'Ph.D.' => 'Ph.D.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function tempatLahir(): array
    {
        $kota = [
            'Banda Aceh', 'Medan', 'Padang', 'Pekanbaru', 'Jambi', 'Palembang',
            'Bengkulu', 'Bandar Lampung', 'Pangkal Pinang', 'Tanjung Pinang',
            'Batam', 'Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Bekasi',
            'Bandung', 'Semarang', 'Surabaya', 'Malang', 'Sidoarjo',
            'Yogyakarta', 'Solo', 'Denpasar', 'Mataram', 'Kupang',
            'Pontianak', 'Banjarmasin', 'Palangka Raya', 'Samarinda', 'Balikpapan',
            'Makassar', 'Manado', 'Palu', 'Kendari', 'Gorontalo', 'Mamuju',
            'Ambon', 'Sofifi', 'Jayapura', 'Manokwari', 'Sorong',
            'Sumenep', 'Probolinggo', 'Jember', 'Kediri', 'Madiun',
        ];

        return array_combine($kota, $kota);
    }

    /**
     * @return array<string, string>
     */
    public static function bidangKeahlian(): array
    {
        $bidang = [
            'Kecerdasan Buatan',
            'Rekayasa Perangkat Lunak',
            'Jaringan Komputer',
            'Sistem Informasi',
            'Data Science',
            'Keamanan Informasi',
            'Interaksi Manusia dan Komputer',
        ];

        return array_combine($bidang, $bidang);
    }

    public static function pendidikanDariGelar(?string $gelarDepan, ?string $gelarBelakang): ?string
    {
        $depan = trim((string) $gelarDepan);
        $belakang = trim((string) $gelarBelakang);

        if (str_contains($depan, 'Dr.') || $belakang === 'Ph.D.') {
            return 'S3';
        }

        if (str_starts_with($belakang, 'M.')) {
            return 'S2';
        }

        if (str_starts_with($belakang, 'S.')) {
            return 'S1';
        }

        return null;
    }
}
