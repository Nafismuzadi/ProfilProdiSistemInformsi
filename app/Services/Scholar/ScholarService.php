<?php

namespace App\Services\Scholar;

use Illuminate\Support\Facades\Cache;

class ScholarService
{
    public function __construct(private readonly SerpApiClient $client) {}

    public function extractAuthorId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $url = trim($url);

        if (preg_match('/[?&]user=([A-Za-z0-9_\-]+)/', $url, $matches)) {
            return $matches[1];
        }

        // ID mentah tanpa URL.
        if (preg_match('/^[A-Za-z0-9_\-]{5,64}$/', $url)) {
            return $url;
        }

        return null;
    }

    public function fetch(?string $url, bool $force = false): ScholarProfile
    {
        $authorId = $this->extractAuthorId($url)
            ?? throw ScholarException::invalidUrl((string) $url);

        $cacheKey = 'scholar:author:'.$authorId;

        if (! $force) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return ScholarProfile::fromSerpApi($cached, $authorId);
            }
        }

        $this->guardQuota();

        $payload = $this->client->author($authorId, $force);

        Cache::put($cacheKey, $payload, now()->addDay());

        return ScholarProfile::fromSerpApi($payload, $authorId);
    }

    public function remainingQuota(): int
    {
        $limit = (int) config('services.serpapi.monthly_limit');

        return max(0, $limit - (int) Cache::get($this->usageKey(), 0));
    }

    private function guardQuota(): void
    {
        $limit = (int) config('services.serpapi.monthly_limit');
        $used = (int) Cache::get($this->usageKey(), 0);

        if ($used >= $limit) {
            throw ScholarException::quotaExceeded($used, $limit);
        }

        Cache::increment($this->usageKey());
    }

    private function usageKey(): string
    {
        return 'serpapi:usage:'.now()->format('Y-m');
    }
}
