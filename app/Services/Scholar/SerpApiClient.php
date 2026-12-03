<?php

namespace App\Services\Scholar;

use Illuminate\Support\Facades\Http;

class SerpApiClient
{
    private const ENDPOINT = 'https://serpapi.com/search';

    /**
     * @return array<string, mixed>
     */
    public function author(string $authorId, bool $force = false): array
    {
        $key = config('services.serpapi.key');

        if (blank($key)) {
            throw ScholarException::missingKey();
        }

        $response = Http::timeout(20)
            ->retry(2, 500, throw: false)
            ->get(self::ENDPOINT, array_filter([
                'engine' => 'google_scholar_author',
                'author_id' => $authorId,
                'hl' => 'id',
                'num' => 100,
                'no_cache' => $force ? 'true' : null,
                'api_key' => $key,
            ], fn ($value) => $value !== null));

        if ($response->status() === 401) {
            throw ScholarException::unauthorized();
        }

        if ($response->status() === 429) {
            throw ScholarException::rateLimited();
        }

        if ($response->failed()) {
            throw ScholarException::requestFailed('HTTP '.$response->status());
        }

        /** @var array<string, mixed> $payload */
        $payload = $response->json() ?? [];

        if (($payload['error'] ?? null) !== null) {
            throw ScholarException::requestFailed((string) $payload['error']);
        }

        if (blank($payload['author'] ?? null)) {
            throw ScholarException::authorNotFound($authorId);
        }

        return $payload;
    }
}
