<?php

namespace App\Services;

use App\Models\RadarReaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class TechRadarRepository
{
    public function __construct(
        private readonly ?string $contentDirectory = null,
    ) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(string $locale = 'id', ?string $tag = null, ?string $search = null): array
    {
        $locale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $dir = $this->contentDirectory ?? base_path('content/radar');

        if (! File::isDirectory($dir)) {
            return [];
        }

        try {
            $reactionCounts = RadarReaction::query()->pluck('insightful_count', 'slug');
        } catch (Throwable) {
            $reactionCounts = new Collection;
        }
        $posts = [];

        foreach (File::files($dir) as $file) {
            if ($file->getExtension() !== 'md') {
                continue;
            }

            $parsed = $this->parseFile($file->getPathname(), $locale, $reactionCounts);

            if ($parsed !== null) {
                $posts[] = $parsed;
            }
        }

        usort($posts, fn (array $a, array $b) => strcmp((string) $b['date'], (string) $a['date']));

        if ($tag !== null && trim($tag) !== '') {
            $needle = strtolower(trim($tag));
            $posts = array_values(array_filter(
                $posts,
                fn (array $post) => in_array($needle, array_map('strtolower', $post['tags']), true),
            ));
        }

        if ($search !== null && trim($search) !== '') {
            $query = strtolower(trim($search));
            $posts = array_values(array_filter($posts, function (array $post) use ($query): bool {
                $haystack = strtolower(implode(' ', [
                    $post['title'],
                    $post['summary'],
                    $post['takeaway'],
                    implode(' ', $post['tags']),
                ]));

                return str_contains($haystack, $query);
            }));
        }

        return $posts;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug, string $locale = 'id'): ?array
    {
        foreach ($this->all($locale) as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    /**
     * @param  \Illuminate\Support\Collection<string, int>  $reactionCounts
     * @return array<string, mixed>|null
     */
    private function parseFile(string $path, string $locale, $reactionCounts): ?array
    {
        $raw = File::get($path);

        if (! preg_match('/^---json\s*\R(.*?)\R---\s*\R(.*)$/s', $raw, $matches)) {
            return null;
        }

        $meta = json_decode($matches[1], true);

        if (! is_array($meta) || empty($meta['slug'])) {
            return null;
        }

        $bodySection = $this->extractLocaleBody($matches[2], $locale);
        $slug = (string) $meta['slug'];

        return [
            'slug' => $slug,
            'date' => (string) ($meta['date'] ?? ''),
            'reading_minutes' => (int) ($meta['reading_minutes'] ?? 2),
            'tags' => array_values((array) ($meta['tags'] ?? [])),
            'title' => (string) ($meta["title_{$locale}"] ?? $meta['title_id'] ?? $slug),
            'summary' => (string) ($meta["summary_{$locale}"] ?? $meta['summary_id'] ?? ''),
            'takeaway' => (string) ($meta["takeaway_{$locale}"] ?? $meta['takeaway_id'] ?? ''),
            'body_html' => Str::markdown($bodySection, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
            'insightful_count' => (int) ($reactionCounts[$slug] ?? 0),
        ];
    }

    private function extractLocaleBody(string $body, string $locale): string
    {
        $pattern = '/<!--\s*lang:'.preg_quote($locale, '/').'\s*-->(.*?)(?=<!--\s*lang:[a-z]+\s*-->|\z)/s';

        if (preg_match($pattern, $body, $match)) {
            return trim($match[1]);
        }

        if ($locale !== 'id' && preg_match('/<!--\s*lang:id\s*-->(.*?)(?=<!--\s*lang:[a-z]+\s*-->|\z)/s', $body, $fallback)) {
            return trim($fallback[1]);
        }

        return trim($body);
    }
}
