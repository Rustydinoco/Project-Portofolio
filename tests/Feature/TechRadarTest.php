<?php

namespace Tests\Feature;

use App\Services\TechRadarRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechRadarTest extends TestCase
{
    use RefreshDatabase;

    public function test_repository_loads_bilingual_essays_and_filters_by_tag_and_search(): void
    {
        $repo = app(TechRadarRepository::class);
        $allId = $repo->all('id');
        $allEn = $repo->all('en');

        $this->assertCount(3, $allId);
        $this->assertCount(3, $allEn);
        $this->assertNotSame($allId[0]['title'], $allEn[0]['title']);

        $filtered = $repo->all('id', tag: 'architecture');
        $this->assertNotEmpty($filtered);

        foreach ($filtered as $post) {
            $this->assertContains('architecture', $post['tags']);
        }

        $searched = $repo->all('en', search: 'xgboost');
        $this->assertCount(1, $searched);
    }

    public function test_reaction_endpoint_increments_once_per_session_and_rejects_unknown_slug(): void
    {
        $this->postJson('/api/radar/does-not-exist/react')->assertNotFound();

        $this->postJson('/api/radar/rabbitmq-vs-overengineering/react')
            ->assertOk()
            ->assertJsonPath('slug', 'rabbitmq-vs-overengineering')
            ->assertJsonPath('insightful_count', 1)
            ->assertJsonPath('reacted', true);

        // Second click in the same session must not inflate the count
        $this->postJson('/api/radar/rabbitmq-vs-overengineering/react')
            ->assertOk()
            ->assertJsonPath('insightful_count', 1)
            ->assertJsonPath('reacted', true);
    }
}
