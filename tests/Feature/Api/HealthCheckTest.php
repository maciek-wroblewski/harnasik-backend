<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_api_health_endpoint_returns_successful_response(): void
    {
        $response = $this->getJson('/api/health');

        $response
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
                'service' => 'harnasik-api',
            ]);
    }

    public function test_api_allows_requests_from_frontend_origin(): void
    {
        $response = $this->getJson('/api/health', [
            'Origin' => 'http://localhost:5173',
        ]);

        $response
            ->assertOk()
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');
    }
}