<?php

namespace App\Services\Scholar;

use RuntimeException;

class ScholarException extends RuntimeException
{
    public static function missingKey(): self
    {
        return new self('API key SerpAPI belum diatur. Tambahkan SERPAPI_KEY di file .env.');
    }

    public static function invalidUrl(string $url): self
    {
        return new self('URL Google Scholar tidak valid: '.$url.'. Contoh: https://scholar.google.com/citations?user=ABC123');
    }

    public static function quotaExceeded(int $used, int $limit): self
    {
        return new self("Kuota SerpAPI bulan ini sudah habis ({$used}/{$limit}). Data yang sudah tersimpan tetap bisa dipakai.");
    }

    public static function unauthorized(): self
    {
        return new self('API key SerpAPI ditolak. Periksa kembali nilai SERPAPI_KEY.');
    }

    public static function rateLimited(): self
    {
        return new self('Terlalu banyak permintaan ke SerpAPI. Coba lagi beberapa saat.');
    }

    public static function authorNotFound(string $authorId): self
    {
        return new self("Profil Google Scholar dengan ID {$authorId} tidak ditemukan.");
    }

    public static function requestFailed(string $message): self
    {
        return new self('Gagal mengambil data dari SerpAPI: '.$message);
    }
}
