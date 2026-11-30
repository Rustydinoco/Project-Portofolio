<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_all_sections_and_switches_locale_safely(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Tech Radar')
            ->assertSee('/api/status')
            ->assertSee('/api/lab/stats')
            ->assertSee('pixel-shell');

        $this->post('/locale/en')->assertRedirect();
        $this->assertSame('en', session('locale'));

        // Unsupported locale falls back safely to id
        $this->post('/locale/fr')->assertRedirect();
        $this->assertSame('id', session('locale'));
    }

    public function test_cv_download_handles_missing_pdf_gracefully_and_radar_article_renders(): void
    {
        $this->get('/cv/download')->assertNotFound();

        $this->get('/radar/rabbitmq-vs-overengineering')
            ->assertOk()
            ->assertSee('RabbitMQ');
    }
}
