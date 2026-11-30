<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class ProjectStatusService
{
    public const CACHE_TTL_SECONDS = 300;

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
                ? trim((string) ($project['repo_slug'] ?? ''))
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

            $results[$key] = Cache::remember(
                $cacheKey,
                self::CACHE_TTL_SECONDS,
                fn () => $type === 'github'
                    ? $this->checkGithubRepo($target)
                    : $this->checkHttpEndpoint($target),
            );
        }

        return $results;
    }

    /**
     * @return array{status: string, checked_at: string, meta: array<string, mixed>}
     */
    private function checkHttpEndpoint(string $url): array
    {
        $checkedAt = now()->toIso8601String();

        try {
            $response = Http::timeout(3)
                ->connectTimeout(2)
                ->withHeaders(['User-Agent' => 'InternshipPortfolioHealthCheck/1.0'])
                ->get($url);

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
            $response = Http::timeout(3)
                ->connectTimeout(2)
                ->withHeaders([
                    'Accept' => 'application/vnd.github+json',
                    'User-Agent' => 'InternshipPortfolioHealthCheck/1.0',
                ])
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
