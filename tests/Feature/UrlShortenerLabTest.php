<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UrlShortenerLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_unsafe_private_and_self_loop_urls(): void
    {
        $badUrls = [
            'javascript:alert(1)',
            'http://127.0.0.1/admin',
            'http://169.254.169.254/latest/meta-data/',
            'http://10.0.0.5/internal',
            'http://localhost:8000/s/abc123',
            rtrim((string) config('app.url'), '/').'/s/abc123',
            "https://example.com/\r\nSet-Cookie: a=b",
            'https://example .com',
            'http://[::ffff:127.0.0.1]/admin',
            'http://0177.0.0.1/',
            'http://0x7f.0.0.1/',
            'http://127.1/',
        ];

        foreach ($badUrls as $badUrl) {
            $this->postJson('/api/lab/shorten', ['url' => $badUrl])
                ->assertStatus(422);
        }
    }

    public function test_shorten_public_redirect_click_logging_and_session_scoping(): void
    {
        $this->seed(PortfolioDemoSeeder::class);

        $this->postJson('/api/lab/shorten', [
            'url' => 'https://laravel.com/docs',
            'alias' => 'lara-docs',
        ])
            ->assertCreated()
            ->assertJsonPath('code', 'lara-docs')
            ->assertJsonPath('click_count', 0);

        $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
            'Referer' => 'https://linkedin.com/in/recruiter',
        ])
            ->get('/s/lara-docs')
            ->assertRedirect('https://laravel.com/docs');

        $this->getJson('/api/lab/stats')
            ->assertOk()
            ->assertJsonFragment(['code' => 'lara-docs', 'click_count' => 1])
            ->assertJsonFragment(['code' => 'lara-docs', 'device_type' => 'Mobile', 'browser' => 'Safari']);

        // Fresh visitor session must NOT see Session A's private link in monitor stats
        $this->flushSession();
        $linksForB = $this->getJson('/api/lab/stats')->assertOk()->json('links');
        $this->assertNotContains('lara-docs', array_column($linksForB, 'code'));

        // Yet /s/lara-docs still redirects publicly for anyone with the link
        $this->get('/s/lara-docs')->assertRedirect('https://laravel.com/docs');
    }

    public function test_rejects_mixed_case_duplicate_alias_with_422(): void
    {
        $this->seed(PortfolioDemoSeeder::class);

        $this->postJson('/api/lab/shorten', [
            'url' => 'https://laravel.com/docs',
            'alias' => 'Demo-Laravel',
        ])->assertStatus(422);
    }
}
