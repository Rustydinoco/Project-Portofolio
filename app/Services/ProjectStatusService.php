<?php

namespace App\Services;

use Composer\CaBundle\CaBundle;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ProjectStatusService
{
    public const CACHE_TTL_SECONDS = 300;

    public const UNAVAILABLE_CACHE_TTL_SECONDS = 30;

    public static function normalizeGithubSlug(string $value): string
    {
        $slug = trim($value);
        $slug = preg_replace('#^https?://(?:www\.)?github\.com/#i', '', $slug) ?? $slug;
        $slug = preg_replace('/\.git$/i', '', $slug) ?? $slug;

        return trim($slug, '/');
    }

    /**
     * @return array<string, array{status: string, checked_at: string, meta: array<string, mixed>}>
     */
    public function getStatuses(): array
    {
        $results = [];

        foreach (config('portfolio.projects', []) as $project) {
            $key = $project['key'];
            $type = $project['type'] ?? 'web';
            $target = $type === 'github'
                ? self::normalizeGithubSlug((string) ($project['repo_slug'] ?? ''))
                : trim((string) ($project['url'] ?? ''));

            if ($target === '') {
                $results[$key] = [
                    'status' => 'unconfigured',
                    'checked_at' => now()->toIso8601String(),
                    'meta' => [],
                ];

                continue;
            }

            $cacheKey = 'portfolio:status:'.$key.':'.md5($target);
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                $results[$key] = $cached;

                continue;
            }

            $result = $type === 'github'
                ? $this->checkGithubRepo($target)
                : $this->checkHttpEndpoint($target);

            $ttl = $result['status'] === 'online'
                ? self::CACHE_TTL_SECONDS
                : self::UNAVAILABLE_CACHE_TTL_SECONDS;

            Cache::put($cacheKey, $result, $ttl);

            $results[$key] = $result;
        }

        return $results;
    }

    private function httpClient(): PendingRequest
    {
        return Http::withOptions([
            'verify' => CaBundle::getSystemCaRootBundlePath(),
        ])
            ->timeout(6)
            ->connectTimeout(3)
            ->withHeaders(['User-Agent' => 'InternshipPortfolioHealthCheck/1.0']);
    }

    /**
     * @return array{status: string, checked_at: string, meta: array<string, mixed>}
     */
    private function checkHttpEndpoint(string $url): array
    {
        $checkedAt = now()->toIso8601String();

        try {
            $response = $this->httpClient()->get($url);

            $isUp = $response->status() >= 200 && $response->status() < 400;

            return [
                'status' => $isUp ? 'online' : 'unavailable',
                'checked_at' => $checkedAt,
                'meta' => [
                    'http_status' => $response->status(),
                ],
            ];
        } catch (Throwable) {
            return [
                'status' => 'unavailable',
                'checked_at' => $checkedAt,
                'meta' => [],
            ];
        }
    }

    /**
     * @return array{status: string, checked_at: string, meta: array<string, mixed>}
     */
    private function checkGithubRepo(string $repoSlug): array
    {
        $checkedAt = now()->toIso8601String();

        try {
            $response = $this->httpClient()
                ->withHeaders(['Accept' => 'application/vnd.github+json'])
                ->get('https://api.github.com/repos/'.$repoSlug);

            if (! $response->successful()) {
                return [
                    'status' => 'unavailable',
                    'checked_at' => $checkedAt,
                    'meta' => [],
                ];
            }

            $data = $response->json();

            return [
                'status' => 'online',
                'checked_at' => $checkedAt,
                'meta' => [
                    'stars' => $data['stargazers_count'] ?? 0,
                    'language' => $data['language'] ?? null,
                    'updated_at' => $data['pushed_at'] ?? null,
                ],
            ];
        } catch (Throwable) {
            return [
                'status' => 'unavailable',
                'checked_at' => $checkedAt,
                'meta' => [],
            ];
        }
    }
}
