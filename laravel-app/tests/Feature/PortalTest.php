<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalTest extends TestCase
{
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Bulut Altyapı', false);
        $response->assertSee('Servis Envanteri', false);
    }

    public function test_architecture_page_loads_successfully(): void
    {
        $response = $this->get('/mimari');

        $response->assertStatus(200);
        $response->assertSee('GCP Compute Engine vs. Cloudflare Workers', false);
        $response->assertSee('100.000 istek / gün', false);
    }

    public function test_api_status_returns_valid_json_with_debug_disabled(): void
    {
        config(['app.debug' => false]);

        $response = $this->getJson('/api/status');

        $response->assertStatus(200)
            ->assertJson([
                'author' => 'Melih Karaahmet',
                'status' => 'operational',
                'app_debug' => false,
            ])
            ->assertJsonStructure([
                'project',
                'runtime',
                'platform',
                'endpoints',
                'timestamp_utc',
            ]);
    }

    public function test_api_services_returns_all_and_filters_by_category(): void
    {
        $all = $this->getJson('/api/services');
        $all->assertStatus(200)->assertJson(['count' => 6, 'category' => 'all']);

        $edge = $this->getJson('/api/services?category=edge');
        $edge->assertStatus(200)->assertJson([
            'count' => 1,
            'category' => 'edge',
        ]);
        $this->assertSame('cloudflare-workers-edge', $edge->json('services.0.id'));
    }

    public function test_api_compare_returns_comparison_and_adaptation_map(): void
    {
        $response = $this->getJson('/api/compare');

        $response->assertStatus(200)
            ->assertJsonCount(4, 'comparison')
            ->assertJsonCount(6, 'workers_free_plan')
            ->assertJsonCount(5, 'adaptation_map');
    }
}
