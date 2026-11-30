<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProjectStatusApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_unconfigured_urls_return_unconfigured_without_outbound_requests(): void
    {
        Http::fake();
        config()->set('portfolio.projects.0.url', '');
        config()->set('portfolio.projects.1.url', '');
        config()->set('portfolio.projects.2.repo_slug', '');

        $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('projects.ukm_app.status', 'unconfigured')
            ->assertJsonPath('projects.stock_predictor.status', 'unconfigured')
            ->assertJsonPath('projects.url_shortener.status', 'unconfigured');

        Http::assertNothingSent();
    }

    public function test_configured_services_return_online_and_unavailable_safely_and_cache_results(): void
    {
        Http::fake([
            'https://ukm.example.com' => Http::response('OK', 200),
            'https://ml.example.com' => Http::response('Service Unavailable', 503),
            'https://api.github.com/repos/user/url-shortener' => Http::response([
                'stargazers_count' => 7,
                'language' => 'Python',
                'pushed_at' => '2026-11-01T10:00:00Z',
            ], 200),
        ]);

        config()->set('portfolio.projects.0.url', 'https://ukm.example.com');
        config()->set('portfolio.projects.1.url', 'https://ml.example.com');
        config()->set('portfolio.projects.2.repo_slug', 'user/url-shortener');

        $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('projects.ukm_app.status', 'online')
            ->assertJsonPath('projects.stock_predictor.status', 'unavailable')
            ->assertJsonPath('projects.url_shortener.status', 'online')
            ->assertJsonPath('projects.url_shortener.meta.stars', 7)
            ->assertJsonPath('projects.url_shortener.meta.language', 'Python');

        $this->getJson('/api/status')->assertOk();
        Http::assertSentCount(3);
    }

    public function test_github_full_url_is_normalized_to_owner_repo_slug(): void
    {
        Http::fake([
            'https://api.github.com/repos/Rustydinoco/Url_Shortener_Lab' => Http::response([
                'stargazers_count' => 3,
                'language' => 'Python',
                'pushed_at' => '2026-11-20T08:00:00Z',
            ], 200),
        ]);

        config()->set('portfolio.projects.0.url', '');
        config()->set('portfolio.projects.1.url', '');
        config()->set('portfolio.projects.2.repo_slug', 'https://github.com/Rustydinoco/Url_Shortener_Lab/');

        $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('projects.url_shortener.status', 'online')
            ->assertJsonPath('projects.url_shortener.meta.stars', 3)
            ->assertJsonPath('projects.url_shortener.meta.language', 'Python');
    }

    public function test_connection_exception_returns_unavailable_without_500(): void
    {
        Http::fake(function (): void {
            throw new ConnectionException('Connection timed out');
        });

        config()->set('portfolio.projects.0.url', 'https://ukm.example.com');
        config()->set('portfolio.projects.1.url', '');
        config()->set('portfolio.projects.2.repo_slug', '');

        $this->getJson('/api/status')
            ->assertOk()
            ->assertJsonPath('projects.ukm_app.status', 'unavailable');
    }
}
