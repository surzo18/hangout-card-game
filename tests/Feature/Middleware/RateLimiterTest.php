<?php

namespace Middleware;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RateLimiterTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Register temporary route with global throttle
        Route::middleware(['web', 'throttle:global'])
            ->get('/test-throttle', fn () => response('OK'));
    }

    public function test_throttle_blocks_requests_after_limit(): void
    {
        // Hit the route 61 times (limit is 60)
        for ($i = 0; $i < 60; $i++) {
            $response = $this->get('/test-throttle');
            $response->assertOk();
        }

        // The 61st request should be blocked
        $response = $this->get('/test-throttle');

        $response->assertStatus(429);
        $this->assertStringContainsString('429', $response->getContent());
    }
}
