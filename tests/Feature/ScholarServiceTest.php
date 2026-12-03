<?php

namespace Tests\Feature;

use App\Services\Scholar\ScholarException;
use App\Services\Scholar\ScholarService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ScholarServiceTest extends TestCase
{
    private function fakePayload(): array
    {
        return [
            'author' => [
                'name' => 'Budi Santoso',
                'affiliations' => 'Universitas Contoh',
                'interests' => [
                    ['title' => 'Machine Learning'],
                    ['title' => 'Data Mining'],
                ],
            ],
            'cited_by' => [
                'table' => [[
                    'citations' => ['all' => 1234],
                    'h_index' => ['all' => 12],
                    'i10_index' => ['all' => 18],
                ]],
            ],
            'articles' => [[
                'title' => 'Penerapan ML untuk Deteksi Anomali',
                'authors' => 'B Santoso, A Wijaya',
                'publication' => 'Jurnal Ilmu Komputer 9 (2), 45-60, 2024',
                'year' => '2024',
                'link' => 'https://scholar.google.com/citations?view_op=view_citation&user=ABC123',
            ]],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.serpapi.key', 'test-key');
        config()->set('services.serpapi.monthly_limit', 100);
        Cache::flush();
    }

    public function test_extracts_author_id_from_url(): void
    {
        $service = app(ScholarService::class);

        $this->assertSame('ABC123', $service->extractAuthorId('https://scholar.google.com/citations?user=ABC123&hl=id'));
        $this->assertSame('ABC123', $service->extractAuthorId('ABC123'));
        $this->assertNull($service->extractAuthorId('https://example.com/nope'));
        $this->assertNull($service->extractAuthorId(null));
    }

    public function test_parses_payload_into_profile(): void
    {
        Http::fake(['serpapi.com/*' => Http::response($this->fakePayload())]);

        $profile = app(ScholarService::class)->fetch('https://scholar.google.com/citations?user=ABC123');

        $this->assertSame('Budi Santoso', $profile->name);
        $this->assertSame(1234, $profile->citations);
        $this->assertSame(12, $profile->hIndex);
        $this->assertSame(18, $profile->i10Index);
        $this->assertSame('Machine Learning, Data Mining', $profile->interestsLabel());
        $this->assertSame('https://scholar.google.com/citations?user=ABC123', $profile->scholarUrl());

        $rows = $profile->toPublicationRows();
        $this->assertCount(1, $rows);
        $this->assertSame('Penerapan ML untuk Deteksi Anomali', $rows[0]['judul']);
        $this->assertSame(2024, $rows[0]['tahun']);
        $this->assertSame('Jurnal Ilmu Komputer', $rows[0]['jurnal']);
        $this->assertSame('Google Scholar', $rows[0]['indeks']);
    }

    public function test_cache_prevents_second_request(): void
    {
        Http::fake(['serpapi.com/*' => Http::response($this->fakePayload())]);

        $service = app(ScholarService::class);
        $service->fetch('https://scholar.google.com/citations?user=ABC123');
        $service->fetch('https://scholar.google.com/citations?user=ABC123');

        Http::assertSentCount(1);
    }

    public function test_force_bypasses_cache(): void
    {
        Http::fake(['serpapi.com/*' => Http::response($this->fakePayload())]);

        $service = app(ScholarService::class);
        $service->fetch('https://scholar.google.com/citations?user=ABC123');
        $service->fetch('https://scholar.google.com/citations?user=ABC123', force: true);

        Http::assertSentCount(2);
    }

    public function test_invalid_url_throws(): void
    {
        $this->expectException(ScholarException::class);

        app(ScholarService::class)->fetch('https://example.com/bukan-scholar');
    }

    public function test_missing_key_throws(): void
    {
        config()->set('services.serpapi.key', null);

        $this->expectException(ScholarException::class);

        app(ScholarService::class)->fetch('https://scholar.google.com/citations?user=ABC123');
    }

    public function test_quota_guard_blocks_requests(): void
    {
        config()->set('services.serpapi.monthly_limit', 1);
        Http::fake(['serpapi.com/*' => Http::response($this->fakePayload())]);

        $service = app(ScholarService::class);
        $service->fetch('https://scholar.google.com/citations?user=AAA111');

        $this->expectException(ScholarException::class);
        $service->fetch('https://scholar.google.com/citations?user=BBB222');
    }

    public function test_unauthorized_response_throws(): void
    {
        Http::fake(['serpapi.com/*' => Http::response([], 401)]);

        $this->expectException(ScholarException::class);

        app(ScholarService::class)->fetch('https://scholar.google.com/citations?user=ABC123');
    }
}
