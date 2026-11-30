<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioConfigAndLocaleTest extends TestCase
{
    public function test_portfolio_config_defines_three_bilingual_projects_and_locale_defaults_to_id(): void
    {
        $projects = config('portfolio.projects');

        $this->assertIsArray($projects);
        $this->assertCount(3, $projects);

        foreach ($projects as $project) {
            $this->assertArrayHasKey('key', $project);
            $this->assertArrayHasKey('type', $project);
            $this->assertArrayHasKey('id', $project['title']);
            $this->assertArrayHasKey('en', $project['title']);
            $this->assertArrayHasKey('id', $project['hr_summary']);
            $this->assertArrayHasKey('en', $project['hr_summary']);
            $this->assertArrayHasKey('id', $project['tech_summary']);
            $this->assertArrayHasKey('en', $project['tech_summary']);
        }

        $this->assertSame('id', app()->getLocale());
        $this->assertNotSame('portfolio.nav.projects', __('portfolio.nav.projects', [], 'id'));
        $this->assertNotSame('portfolio.nav.projects', __('portfolio.nav.projects', [], 'en'));
    }
}
