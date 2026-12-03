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
        $this->get('/cv/download')
            ->assertOk()
            ->assertDownload('CV-Internship-Portfolio.pdf');

        config()->set('portfolio.profile.cv_path', public_path('cv/missing-cv.pdf'));
        $this->get('/cv/download')->assertNotFound();

        $this->get('/radar/rabbitmq-vs-overengineering')
            ->assertOk()
            ->assertSee('RabbitMQ');
    }

    public function test_hero_renders_profile_photo_and_graceful_fallback_when_missing(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('pixelPortrait')
            ->assertSee('images/profile.jpg')
            ->assertSee('images/profile-pixel.jpg')
            ->assertSee('duration-300');

        config()->set('portfolio.profile.pixel_photo_path', 'images/missing-pixel.jpg');

        $this->get('/')
            ->assertOk()
            ->assertSee('images/profile.jpg')
            ->assertSee('x-ref="canvas"', false)
            ->assertDontSee('images/missing-pixel.jpg');

        config()->set('portfolio.profile.photo_path', 'images/missing-portrait.jpg');

        $this->get('/')
            ->assertOk()
            ->assertSee('pixel-avatar-fallback')
            ->assertDontSee('images/missing-portrait.jpg');
    }

    public function test_pixel_pet_roams_across_homepage_and_radar_article_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('pixelPet()')
            ->assertSee('pixel-pet-stage');

        $this->get('/radar/rabbitmq-vs-overengineering')
            ->assertOk()
            ->assertSee('pixelPet()')
            ->assertSee('pixel-pet-stage');
    }

    public function test_hero_player_card_renders_profile_dossier_modal_with_education_work_and_organization(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PLAYER_PROFILE.SYS')
            ->assertSee('Detail Profil')
            ->assertSee('UPN "Veteran" Jawa Timur')
            ->assertSee('Pengalaman Kerja')
            ->assertSee('Organisasi')
            ->assertSee('x-teleport="body"', false);

        $this->post('/locale/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Profile Details')
            ->assertSee('Education')
            ->assertSee('Organizations');
    }

    public function test_hero_renders_neko_sys_status_bar_and_sleeping_cat(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('nekoDock()')
            ->assertSee('NEKO.SYS')
            ->assertSee('Beri Ikan')
            ->assertSee('neko-sleeping-cat');

        $this->post('/locale/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('Give Treat');
    }

    public function test_project_cards_render_github_repo_links_for_ukm_and_ml_projects(): void
    {
        config()->set('portfolio.projects.0.url', 'https://mbgwa.duckdns.org/');
        config()->set('portfolio.projects.0.repo_slug', 'https://github.com/Rustydinoco/ukm-app');
        config()->set('portfolio.projects.1.url', 'https://ml.streamlit.app/');
        config()->set('portfolio.projects.1.repo_slug', 'Rustydinoco/stock-predictor');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://mbgwa.duckdns.org/')
            ->assertSee('https://github.com/Rustydinoco/ukm-app')
            ->assertSee('https://ml.streamlit.app/')
            ->assertSee('https://github.com/Rustydinoco/stock-predictor');
    }

    public function test_print_portfolio_renders_a4_summary_in_both_locales_with_public_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/portfolio/print');

        $response = $this->get('/portfolio/print')
            ->assertOk()
            ->assertSee('https://bilalachmad.my.id')
            ->assertSee('PT.Semen Indonesia Logistik')
            ->assertSee('3.86/4.0')
            ->assertSee('https://bilalachmad.my.id/#mini-lab')
            ->assertSee('https://bilalachmad.my.id/radar/rabbitmq-vs-overengineering');

        $this->assertSame(3, substr_count($response->getContent(), 'class="a4-sheet"'));

        $this->get('/portfolio/print?lang=fr')
            ->assertOk()
            ->assertSee('Simpan sebagai PDF (A4)');

        $this->get('/portfolio/print?lang=en')
            ->assertOk()
            ->assertSee('Save as PDF (A4)')
            ->assertSee('INTERACTIVE WEB EDITION');
    }
}
