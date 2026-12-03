<?php

namespace App\Services\Scholar;

class ScholarProfile
{
    /**
     * @param  array<int, string>  $interests
     * @param  array<int, array<string, mixed>>  $articles
     */
    public function __construct(
        public readonly string $authorId,
        public readonly string $name,
        public readonly ?string $affiliations,
        public readonly array $interests,
        public readonly ?int $citations,
        public readonly ?int $hIndex,
        public readonly ?int $i10Index,
        public readonly array $articles,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromSerpApi(array $payload, string $authorId): self
    {
        $author = $payload['author'] ?? [];
        $table = $payload['cited_by']['table'][0] ?? [];

        return new self(
            authorId: $authorId,
            name: trim((string) ($author['name'] ?? '')),
            affiliations: filled($author['affiliations'] ?? null) ? (string) $author['affiliations'] : null,
            interests: collect($author['interests'] ?? [])
                ->pluck('title')
                ->filter()
                ->values()
                ->all(),
            citations: self::intOrNull($table['citations']['all'] ?? null),
            hIndex: self::intOrNull($table['h_index']['all'] ?? null),
            i10Index: self::intOrNull($table['i10_index']['all'] ?? null),
            articles: array_values(array_filter(
                $payload['articles'] ?? [],
                fn ($article) => filled($article['title'] ?? null),
            )),
        );
    }

    public function scholarUrl(): string
    {
        return 'https://scholar.google.com/citations?user='.$this->authorId;
    }

    public function interestsLabel(): ?string
    {
        return $this->interests === [] ? null : implode(', ', $this->interests);
    }

    public function metricsLabel(): string
    {
        $parts = [];

        if ($this->citations !== null) {
            $parts[] = number_format($this->citations, 0, ',', '.').' sitasi';
        }

        if ($this->hIndex !== null) {
            $parts[] = 'h-index '.$this->hIndex;
        }

        if ($this->i10Index !== null) {
            $parts[] = 'i10-index '.$this->i10Index;
        }

        return $parts === [] ? 'Statistik sitasi tidak tersedia' : implode(' · ', $parts);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function toPublicationRows(): array
    {
        $rows = [];

        foreach ($this->articles as $article) {
            $judul = trim((string) $article['title']);

            if ($judul === '') {
                continue;
            }

            $tahun = self::intOrNull($article['year'] ?? null);
            $tahun = ($tahun !== null && $tahun >= 1900 && $tahun <= (int) date('Y') + 1) ? $tahun : null;

            $rows[] = [
                'judul' => mb_substr($judul, 0, 255),
                'penulis' => self::truncate($article['authors'] ?? null, 255),
                'jurnal' => self::cleanPublication($article['publication'] ?? null),
                'tahun' => $tahun,
                'jenis' => null,
                'doi' => null,
                'url' => self::truncate($article['link'] ?? null, 255),
                'indeks' => 'Google Scholar',
            ];
        }

        return $rows;
    }

    private static function cleanPublication(mixed $raw): ?string
    {
        if (blank($raw)) {
            return null;
        }

        $text = (string) $raw;

        // Scholar menempelkan volume/terbitan/halaman/tahun:
        // "Jurnal Ilmu Komputer 9 (2), 45-60, 2024"
        // "Genome biology 9 (9), R137, 2008"
        $text = preg_replace('/\s+\d+\s*\([^)]*\)\s*,\s*[^,]*,\s*\d{4}$/', '', $text) ?? $text;

        // Sisa pola tanpa volume: "Jurnal Ilmu Komputer, 45-60, 2024"
        $text = preg_replace('/,\s*[^,]*,\s*\d{4}$/', '', $text) ?? $text;

        return self::truncate(trim($text), 255);
    }

    private static function truncate(mixed $value, int $length): ?string
    {
        if (blank($value)) {
            return null;
        }

        return mb_substr(trim((string) $value), 0, $length);
    }

    private static function intOrNull(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }
}
